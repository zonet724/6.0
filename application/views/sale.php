<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="shortcut icon" href="https://static-assets-web.flixcart.com/batman-returns/batman-returns/p/images/logo_lite-ea579c.png"> -->
    <link rel="stylesheet" href="<?= base_url();  ?>assets/website/css/bootstrap.min.css">
    <title>SALE SALE SALE</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <script src="<?= base_url();  ?>assets/website/js/jquery.min.js"></script>

    <style>
        body,
        a,
        p,
        span,
        div,
        input,
        button,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        button,
        input,
        optgroup,
        select,
        textarea {
            font-family: 'Poppins', sans-serif !important;
        }

        img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .btn-primary {
            position: absolute;
            bottom: 0;
            width: 98%;
            height: 51px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffc107;
            font-size: 18px;
            color: #000;
            border: 0px;
            left: 50%;
            transform: translate(-50%, -5px);
        }

        .blink-btn {
            background: #F44336;
            color: white;
            padding: 10px 12px;
            border-radius: 4px;
            text-transform: inherit;
            box-shadow: rgba(0, 0, 0, 0.16) 0 1px 2px 0;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>
    <img src="<?= base_url("assets/website/images/sale.png") ?>" alt="Sale" width="100%">
    <a href="javascript:void(0)" class="btn btn-primary blink-btn" id="redirectButton">Click Here & Get This Offer Now</a>
    <div style="display:block; width:100%; margin-top:6px;margin-bottom:5px; text-align:center;">
    <div id="timerBox" style="display:inline-block; background-color:#fff3cd; border:2px solid red; border-radius:5px; padding:4px 12px; font-family:Arial, sans-serif; font-size:14px; font-weight:bold; color:#2d2164; text-align:center;">
        <span id="timerText"></span>
    </div>
</div>
<script>
function initTimers() {
    const timers = document.querySelectorAll(".timer-box");
    timers.forEach(timerBox => {
        let timeLeft = parseInt(timerBox.getAttribute("data-seconds"));
        const timerText = timerBox.querySelector(".timerText");

        if (isNaN(timeLeft)) {
            timerText.textContent = "00:00:00";
            return;
        }

        const countdown = setInterval(() => {
            let hours = Math.floor(timeLeft / 3600);
            let minutes = Math.floor((timeLeft % 3600) / 60);
            let seconds = timeLeft % 60;

            if (minutes < 10) minutes = "0" + minutes;
            if (seconds < 10) seconds = "0" + seconds;

            timerText.textContent = `${hours}:${minutes}:${seconds}`;

            if (timeLeft <= 0) {
                clearInterval(countdown);
                timerText.textContent = "Offer Ended";
            }
            timeLeft--;
        }, 1000);
    });
}

// Run after products load via AJAX
$(document).ajaxComplete(function() {
    initTimers();
});

// Also run once on page load (in case products are already there)
$(document).ready(function() {
    initTimers();
});
</script>



</body>

<script>
    $(document).ready(function() {
        $(document).on("click", "#redirectButton", function() {
            window.location.href = '<?= base_url(); ?>'; // Replace with your desired URL
        });
    });
</script>

</html>