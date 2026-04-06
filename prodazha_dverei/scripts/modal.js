// Модальное окно
document.addEventListener('DOMContentLoaded', function () {
    var orderButton = document.getElementById('orderButton');
    var orderModal = document.getElementById('orderModal');
    var closeModal = document.getElementById('closeModal');
    var modalContent = document.querySelector('.modal-content');
    var orderForm = document.getElementById('orderForm');

    orderButton.addEventListener('click', function () {
        orderModal.style.display = 'block';
    });

    closeModal.addEventListener('click', function () {
        orderModal.style.display = 'none';
    });

    modalContent.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    orderForm.addEventListener('submit', function (e) {
        e.preventDefault(); 
        orderModal.style.display = 'none';
    });
});
