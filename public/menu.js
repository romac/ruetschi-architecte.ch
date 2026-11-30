document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll("#menu > ul > li").forEach(function(el) {
        el.addEventListener("mouseover", function() {
            el.classList.add("open");
        });
        el.addEventListener("mouseout", function() {
            el.classList.remove("open");
        });
    });
});
