let image = ['url("image/carousel-1.jpg")', 'url("image/carousel-2.jpg")', ];
let count = 0;
let count1 = image.length - 1;
console.log(count1);
let title = ["unidel", "computing"];
let title1 = ["e-registration", "for computing students"];
let link = ["about.php", "courses.php"];

function play() {
    if (count >= image.length) {
        count = 0;
    }
    let banner = document.querySelector(".banner");
    let text1 = document.querySelector(".text4");
    let text2 = document.querySelector(".t4")
    let but = document.querySelector(".read1")
    banner.style.backgroundImage = image[count];
    but.setAttribute("href", link[count])
    text1.textContent = title[count];
    text2.textContent = title1[count];

    count++;
}
setInterval(play, 4000)
let back = document.querySelector(".backi");
back.onclick = function() {
    let t = count1 - count;
    if (t <= -1) {
        count = 0;
    }

    let banner = document.querySelector(".banner");
    banner.style.backgroundImage = image[count1 - count];
    let text1 = document.querySelector(".text4");
    let text2 = document.querySelector(".t4");
    text1.textContent = title[count1 - count];
    text2.textContent = title1[count1 - count];
    count++;


}

let forware = document.querySelector(".forware");
forware.onclick = function() {
    if (count >= image.length) {
        count = 0;
    }
    let banner = document.querySelector(".banner");
    banner.style.backgroundImage = image[count];
    let text1 = document.querySelector(".text4");
    let text2 = document.querySelector(".t4");
    text1.textContent = title[count];
    text2.textContent = title1[count];
    count++;
}