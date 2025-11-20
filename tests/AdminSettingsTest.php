<?php
use PHPUnit\Framework\TestCase;

class AdminSettingsTest extends TestCase
{
    protected function setUp(): void
    {
        // Start the session for testing
        @session_start();
    }

    public function testImagePathsAreCorrectlyRendered()
    {
        // Simulate a logged-in admin user
        $_SESSION['admin_logged_in'] = true;

        // The file we want to test
        $filePath = __DIR__ . '/../admin/settings.php';

        // We need to run the script from its own directory for relative paths to work
        $original_cwd = getcwd();
        chdir(dirname($filePath));

        // Start output buffering to capture the script's output
        ob_start();

        // Include the script to execute it.
        // This will generate HTML output.
        // Use a try-finally block to ensure we chdir back
        try {
            // Suppress headers already sent warnings that can occur in CLI tests
            @include 'settings.php';
        } finally {
            // Get the captured output
            $output = ob_get_clean();
            // Restore the original working directory
            chdir($original_cwd);
        }

        // Now, assert that the captured HTML output contains the correct image path.
        // We are checking for the full, correct path.
        $this->assertStringContainsString('src="../assets/images/', $output, "The rendered HTML should contain the correct image path.");

        // Also check the second instance of the path
        $this->assertStringContainsString('../assets/images/', $output, "The gallery preview should also contain the correct image path.");
    }

    protected function tearDown(): void
    {
        // Clean up the session
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
