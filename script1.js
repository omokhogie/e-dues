let toggle = document.querySelector(".toggle");
toggle.onclick = function() {
    let link = document.querySelector(".mlink");
    if (link.style.display == "none") {
        link.style.display = "flex"
    } else {
        link.style.display = "none"
    }
}