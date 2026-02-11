window.addEventListener("load", function () {

    document.body.classList.add("loader-hide");

    setTimeout(() => {
        document.body.classList.add("doors-open");
    }, 600);

    setTimeout(() => {
        const content = document.getElementById("main-content");
        if (content) content.style.display = "block";
        document.body.style.overflow = "auto";
    }, 1600);

});

document.addEventListener("DOMContentLoaded", function () {

    let timeleft = 60; // OTP expire time
    let timer = document.querySelector('#otp-timer');
    let resendBtn = document.querySelector('#resendbtn');

    if (!timer || !resendBtn) return; // safety

    resendBtn.disabled = true;

    let otpsec = setInterval(() => {
        timer.innerHTML = `Re-send OTP in ${timeleft} seconds`;
        timeleft--;

        if (timeleft < 0) {
            clearInterval(otpsec);
            timer.innerHTML = `<span class="text-danger">Re-send</span>`;
            resendBtn.disabled = false;
        }
    }, 1000);

});
