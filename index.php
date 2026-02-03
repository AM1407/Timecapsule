<?php
// Define the opening date and convert to JS milliseconds
$targetDate = strtotime("2036-02-03 12:00:00");
$jsEndTime = $targetDate * 1000; 
$targetTime = $targetDate;

// Secret bypass check: use ?preview=laughitoff in URL
$previewMode = isset($_GET['preview']) && $_GET['preview'] == 'laughitoff';
// Final check: Is the time up or are we bypass-testing?
$isUnlocked = (time() >= $targetDate || $previewMode);

include "includes/header.php"; 
?>

<style>
/* Base layout setup for full-screen height */
html, body { height: 100%; margin: 0; overflow-x: hidden; }
body { display: flex; flex-direction: column; min-height: 100vh; }

/* Vertically and horizontally centers the timer/content */
.main-wrapper {
    flex: 1; 
    display: flex;
    align-items: center; 
    justify-content: center;
    padding: 20px;
}

/* Retro digital clock styling */
.timer-style {
    font-family: 'Courier New', monospace;
    font-size: 3rem;
    font-weight: bold;
    color: #d35400; 
    margin-bottom: 20px;
}

/* Limits width of the secret message text */
.capsule-content { width: 100%; max-width: 800px; }

/* Keeps footer at the bottom without overlapping content */
footer { flex-shrink: 0; padding: 0px; background: #f8f9fa; text-align: center; border-top: 1px solid #eee; }

/* PHP-driven CSS: Hides the timer area instantly if unlocked */
<?php if ($isUnlocked) { echo "#countdown-area { display: none; }"; } ?>
</style>

<div class="main-wrapper">
    <div class="container content-area">
        <div class="row">
            <div class="col-md-12 text-center">
                
                <?php if (!$isUnlocked): ?>
                <div id="countdown-area">
                    <hr style="width: 50%; margin: 20px auto;">
                    <h2>Time Remaining</h2>
                    <div id="countdown" class="timer-style">Loading...</div>
                </div>
                <?php endif; ?>

                <div class="capsule-content">
                    <?php
                    if ($isUnlocked) {
                        if ($previewMode) {
                            echo "<div style='color: #d35400; font-size: 10px; margin-bottom: 10px;'>[ PREVIEW MODE ACTIVE ]</div>";
                        }
                        include "text.php"; 
                    } else {
                        echo '<div class="locked-msg" style="opacity: 0.5; font-style: italic;">
                                <p>The capsule is sealed. Check back in a few years.</p>
                              </div>';
                    }
                    ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<script>
<?php if (!$isUnlocked): ?>
// Ticker logic: Only loads if the capsule is still locked
const countToDate = <?php echo $jsEndTime; ?>;

const timer = setInterval(() => {
    const now = new Date().getTime();
    const distance = countToDate - now;

    // Refresh page when timer hits zero to trigger PHP unlock
    if (distance < 0) {
        clearInterval(timer);
        window.location.reload(); 
        return;
    }

    // Standard time calculations
    const hours = Math.floor(distance / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Render formatted time into the UI
    const timerElement = document.getElementById("countdown");
    if (timerElement) {
        timerElement.innerHTML = 
            (hours < 10 ? "0" + hours : hours) + "h " + 
            (minutes < 10 ? "0" + minutes : minutes) + "m " + 
            (seconds < 10 ? "0" + seconds : seconds) + "s ";
    }
}, 1000);
<?php endif; ?>
</script>