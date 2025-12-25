<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class UpdateController extends Controller
{
    public function index()
    {
        $repo = Setting::getValue('github_repo');
        $token = Setting::getValue('github_token');

        // Mask token for display
        $maskedToken = $token ? substr($token, 0, 4) . '...' . substr($token, -4) : null;

        return view('admin.update.index', compact('repo', 'maskedToken'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'github_repo' => 'required|string',
            'github_token' => 'nullable|string',
        ]);

        Setting::setValue('github_repo', $validated['github_repo']);

        if (!empty($validated['github_token'])) {
            Setting::setValue('github_token', $validated['github_token']);
        }

        return back()->with('success', 'Pengaturan update berhasil disimpan.');
    }

    public function checkUpdate()
    {
        try {
            // Check if .git exists
            if (!is_dir(base_path('.git'))) {
                return response()->json([
                    'available' => false,
                    'git_missing' => true,
                    'message' => 'Repository git tidak ditemukan via check directory.'
                ]);
            }

            // Fetch remote
            $this->runGitCommand(['git', 'fetch']);

            // Get local and remote hashes
            $localHash = $this->runGitCommand(['git', 'rev-parse', 'HEAD']);
            $remoteHash = $this->runGitCommand(['git', 'rev-parse', 'origin/main']);

            // Get update count
            $count = $this->runGitCommand(['git', 'rev-list', 'HEAD..origin/main', '--count']);

            // Get generic status message
            $status = ((int) $count > 0) ? "Tersedia {$count} update baru." : "Aplikasi sudah versi terbaru.";

            return response()->json([
                'available' => (int) $count > 0,
                'count' => (int) $count,
                'current_version' => substr($localHash, 0, 7),
                'remote_version' => substr($remoteHash, 0, 7),
                'message' => $status
            ]);

        } catch (\Exception $e) {
            // Check if error is about upstream configuration
            if (str_contains($e->getMessage(), 'no upstream configured')) {
                return response()->json([
                    'available' => false,
                    'git_missing' => true,
                    'message' => 'Konfigurasi Git tidak lengkap (No Upstream). Silakan Inisialisasi Ulang.'
                ]);
            }

            return response()->json([
                'error' => 'Gagal mengecek update: ' . $e->getMessage()
            ], 500);
        }
    }

    public function initializeRepo(Request $request)
    {
        try {
            $token = Setting::getValue('github_token');
            $repo = Setting::getValue('github_repo');

            if (!$token || !$repo) {
                return response()->json(['error' => 'Token atau Repository belum dikonfigurasi.'], 400);
            }

            $authUrl = "https://{$token}@github.com/{$repo}.git";

            // Initialize git
            if (!is_dir(base_path('.git'))) {
                $this->runGitCommand(['git', 'init']);
            }

            // Configure remote (remove first if exists to be safe)
            try {
                $this->runGitCommand(['git', 'remote', 'remove', 'origin']);
            } catch (\Exception $e) {
                // Ignore if origin doesn't exist
            }

            $this->runGitCommand(['git', 'remote', 'add', 'origin', $authUrl]);

            // Fetch
            $this->runGitCommand(['git', 'fetch', 'origin']);

            // Ensure local branch is 'main' and tracking origin/main
            $this->runGitCommand(['git', 'checkout', '-B', 'main']);
            $this->runGitCommand(['git', 'reset', '--hard', 'origin/main']);
            $this->runGitCommand(['git', 'branch', '--set-upstream-to=origin/main', 'main']);

            // Clear cache after reset
            try {
                \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            } catch (\Exception $e) {
                // Ignore
            }

            return response()->json([
                'success' => true,
                'message' => 'Repository berhasil diinisialisasi dan disinkronkan.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal inisialisasi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function doUpdate()
    {
        try {
            $token = Setting::getValue('github_token');
            $repo = Setting::getValue('github_repo');

            if (!$token || !$repo) {
                return response()->json(['error' => 'Token atau Repository belum dikonfigurasi.'], 400);
            }

            // Config git credential helper to use token temporarily if needed?
            // Actually, best way is to construct the URL with token: https://user:token@github.com/repo.git
            // BUT, changing remote URL might be risky or persist the token in .git/config which is bad.
            // Alternative: git pull https://token@github.com/user/repo.git

            // Construct auth URL
            // repo format usually "user/repo"
            $authUrl = "https://{$token}@github.com/{$repo}.git";

            // Pull
            // We use Process to hide secrets from output if possible, but manual masking needed for logs
            $output = $this->runGitCommand(['git', 'pull', 'origin', 'main']);

            // Optimization: Run artisan commands after pull
            // migrate, cache:clear, etc.
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate --force');
                \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            } catch (\Exception $e) {
                // Ignore migration errors, but log them
                Log::error("Migration failed after update: " . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Update berhasil! Output: ' . nl2br($output)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal melakukan update: ' . $e->getMessage()
            ], 500);
        }
    }

    private function runGitCommand($command)
    {
        $result = Process::path(base_path())->run($command);

        if ($result->failed()) {
            throw new \Exception($result->errorOutput() ?: $result->output());
        }

        return trim($result->output());
    }
}
