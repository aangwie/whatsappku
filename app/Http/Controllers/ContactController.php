<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactGroup;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $groups = $user->contactGroups()->get();

        $query = $user->contacts()->with('group');

        if ($request->has('group_id') && $request->group_id != '') {
            $query->where('contact_group_id', $request->group_id);
        }

        $contacts = $query->get();

        return view('contacts.index', compact('contacts', 'groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'contact_group_id' => 'nullable|exists:contact_groups,id',
        ]);

        // Security check for group_id
        if ($validated['contact_group_id']) {
            $group = ContactGroup::find($validated['contact_group_id']);
            if (!$group || $group->user_id !== auth()->id()) {
                $validated['contact_group_id'] = null;
            }
        }

        // Format phone number
        if (substr($validated['phone_number'], 0, 1) === '0') {
            $validated['phone_number'] = '62' . substr($validated['phone_number'], 1);
        }

        auth()->user()->contacts()->create($validated);

        return back()->with('success', 'Kontak berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'contact_group_id' => 'nullable|exists:contact_groups,id',
        ]);

        // Security check for group_id
        if ($validated['contact_group_id']) {
            $group = ContactGroup::find($validated['contact_group_id']);
            if (!$group || $group->user_id !== auth()->id()) {
                $validated['contact_group_id'] = null;
            }
        }

        // Format phone number
        if (substr($validated['phone_number'], 0, 1) === '0') {
            $validated['phone_number'] = '62' . substr($validated['phone_number'], 1);
        }

        $contact->update($validated);

        return back()->with('success', 'Kontak berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== auth()->id()) {
            abort(403);
        }

        $contact->delete();

        return back()->with('success', 'Kontak berhasil dihapus.');
    }

    /**
     * Download Excel template for contact import.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set Headers
        $sheet->setCellValue('A1', 'Nama');
        $sheet->setCellValue('B1', 'Nomor WhatsApp');
        $sheet->setCellValue('C1', 'Grup (Opsional)');

        // Add Example Row
        $sheet->setCellValue('A2', 'Budi Santoso');
        $sheet->setCellValue('B2', '081234567890');
        $sheet->setCellValue('C2', 'Pelanggan');

        $writer = new Xlsx($spreadsheet);
        $fileName = 'template_kontak.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Import contacts from Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
            'contact_group_id' => 'nullable|exists:contact_groups,id',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Remove header row
        array_shift($rows);

        $totalRows = count($rows);
        if ($totalRows === 0) {
            return response()->json(['success' => false, 'message' => 'File Excel kosong.'], 400);
        }

        $imported = 0;
        $errors = 0;
        $user = auth()->user();

        // If a group is selected in the modal, use it. 
        // Otherwise, we might try to match group name from column C if provided.
        $targetGroupId = $request->contact_group_id;

        foreach ($rows as $row) {
            $name = $row[0] ?? null;
            $phone = $row[1] ?? null;
            $groupName = $row[2] ?? null;

            if (!$name || !$phone) {
                $errors++;
                continue;
            }

            // Format phone number
            $phone = preg_replace('/[^0-9]/', '', $phone);
            if (substr($phone, 0, 1) === '0') {
                $phone = '62' . substr($phone, 1);
            } elseif (substr($phone, 0, 2) !== '62') {
                $phone = '62' . $phone;
            }

            $currentGroupId = $targetGroupId;

            // If no target group but group name in Excel, find or create
            if (!$currentGroupId && $groupName) {
                $group = $user->contactGroups()->firstOrCreate(['name' => $groupName]);
                $currentGroupId = $group->id;
            }

            try {
                $user->contacts()->updateOrCreate(
                    ['phone_number' => $phone],
                    ['name' => $name, 'contact_group_id' => $currentGroupId]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengimpor $imported kontak. $errors baris gagal.",
            'imported' => $imported,
            'errors' => $errors
        ]);
    }
}
