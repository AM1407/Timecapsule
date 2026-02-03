<?php
// 1. PHP Logic at the top
$time = time();
$jsEndTime = strtotime('+10 years', $time) * 1000;

include "includes/header.php"; 
?>
<style>
    /* Sticky Footer Layout */
html, body {
    height: 100%;
    margin: 0;
}

body {
    display: flex;
    flex-direction: column;
}

.main-wrapper {
    flex: 1 0 auto; /* Pushes footer down */
    display: flex;
    align-items: center; /* Vertical Center */
    justify-content: center; /* Horizontal Center */
}

/* Timer Styling */
.timer-style {
    font-family: 'Courier New', monospace;
    font-size: 3rem;
    font-weight: bold;
    color: #d35400; /* Espresso/Orange tint */
    padding: 20px;
}

footer {
    flex-shrink: 0;
    padding: 0px;
    background: #f8f9fa;
    text-align: center;
}
</style>

<div class="main-wrapper">
    <div class="container content-area">
        <div class="row">
            <div class="col-md-12 text-center">
                
                
                <hr>
                
                <h2>Time Remaining</h2>
                <div id="countdown" class="timer-style">
                    Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<?php

    $contents = file_get_contents("text.php");
    
    // PHP uses seconds, so we compare Unix timestamps
    // We divide $jsEndTime by 1000 because your JS variable was in milliseconds
    $targetTime = $jsEndTime / 1000; 

    if ($targetTime - time() <= 0) {
        echo $contents;
    } else {
        echo "<p>The content will be available once the timer reaches zero.</p>";
    }
?>

<?php include "includes/footer.php"; ?>

<script>
const countToDate = <?php echo $jsEndTime; ?>;
const timer = setInterval(() => {
    const now = new Date().getTime();
    const distance = countToDate - now;

    const hours = Math.floor(distance / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("countdown").innerHTML = 
        (hours < 10 ? "0" + hours : hours) + "h " + 
        (minutes < 10 ? "0" + minutes : minutes) + "m " + 
        (seconds < 10 ? "0" + seconds : seconds) + "s ";

    if (distance < 0) {
        clearInterval(timer);
        document.getElementById("countdown").innerHTML = "EXPIRED";
    }
}, 1000);
</script>



