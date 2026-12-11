function startTimer(elementId, totalSeconds) {
    let timeLeft = totalSeconds;

    function updateTimer() {
        if (timeLeft <= 0) {
            document.getElementById(elementId).innerHTML = "00h : 00m : 00s";
            clearInterval(timerInterval);
            return;
        }

        let hours = Math.floor(timeLeft / 3600);
        let minutes = Math.floor((timeLeft % 3600) / 60);
        let seconds = timeLeft % 60;

        document.getElementById(elementId).innerHTML =
            "⏱️ " +
            hours.toString().padStart(2, "0") + "h : " +
            minutes.toString().padStart(2, "0") + "m : " +
            seconds.toString().padStart(2, "0") + "s";

        timeLeft--;
    }

    updateTimer();
    let timerInterval = setInterval(updateTimer, 1000);
}
