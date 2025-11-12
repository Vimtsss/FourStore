document.addEventListener("DOMContentLoaded", function() {
    const loader = document.getElementById("loading-screen");
    // short delay so the loading screen is visible only briefly
    setTimeout(() => {
        if(loader){ loader.classList.add("fade-out"); setTimeout(()=>loader.remove(),800); }
    }, 600);
});
