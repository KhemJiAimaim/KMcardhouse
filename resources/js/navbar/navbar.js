document.addEventListener("DOMContentLoaded", function () {
    const openMenu = document.getElementById("open_menu");
    const cardMenu = document.getElementById("card_menu");
    const arrowUp = document.getElementById("arrow-up");

    openMenu.addEventListener("click", function (e) {
        e.preventDefault();

        if (cardMenu.classList.contains("invisible")) {
            // เปิดเมนู
            cardMenu.classList.remove("invisible", "opacity-0", "-translate-y-2");
            cardMenu.classList.add("opacity-100", "translate-y-0");
            arrowUp.classList.add("rotate-180");
        } else {
            // ปิดเมนู
            cardMenu.classList.add("opacity-0", "-translate-y-2");
            cardMenu.classList.remove("opacity-100", "translate-y-0");
            setTimeout(() => cardMenu.classList.add("invisible"), 300); // รอ transition 300ms
            arrowUp.classList.remove("rotate-180");
        }
    });

    // ปิดเมนูถ้าคลิกรอบนอก
    document.addEventListener("click", function (e) {
        if (!openMenu.contains(e.target) && !cardMenu.contains(e.target) && !cardMenu.classList.contains("invisible")) {
            cardMenu.classList.add("opacity-0", "-translate-y-2");
            cardMenu.classList.remove("opacity-100", "translate-y-0");
            setTimeout(() => cardMenu.classList.add("invisible"), 300);
            arrowUp.classList.remove("rotate-180");
        }
    });
});


const navbar = document.getElementById("navbar");

// ตรวจจับการเลื่อนหน้า
window.addEventListener("scroll", () => {
    if (window.scrollY > 30) {
        // เมื่อเลื่อนลง
        navbar.classList.add("top-0", "my-3");
        navbar.classList.remove("my-3");


    } else {
        // เมื่อเลื่อนขึ้น
        navbar.classList.remove("top-0", "my-3");
        navbar.classList.add("my-3");


    }
});