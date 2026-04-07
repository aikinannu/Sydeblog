document.addEventListener("scroll", function() {
    const bar = document.getElementById("readingProgress");
    if (!bar) return;

    const scrollTop = window.scrollY;
    const docHeight = document.body.scrollHeight - window.innerHeight;
    const scrollPercent = (scrollTop / docHeight) * 100;

    bar.style.width = scrollPercent + "%";
});