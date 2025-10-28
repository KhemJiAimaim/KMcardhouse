document.addEventListener("DOMContentLoaded", function () {
    const detail = document.getElementById("mobile-menu");
    const detailProduct = document.getElementById("m-fillter");
    const closeModal = document.getElementById("close-fillter");

    // เมื่อคลิก detail ให้แสดง modal
    detail.addEventListener("click", function () {
        detailProduct.classList.remove("hidden");
    });

    // เมื่อคลิกปิด modal
    closeModal.addEventListener("click", function () {
        detailProduct.classList.add("hidden");
    });

    // ปิด modal เมื่อคลิกด้านนอก modal-content
    detailProduct.addEventListener("click", function (e) {
        if (e.target === detailProduct) {
            detailProduct.classList.add("hidden");
        }
    });
});
