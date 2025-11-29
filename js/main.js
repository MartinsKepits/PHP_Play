const checkboxes = document.querySelectorAll('input[type=checkbox]');

checkboxes.forEach(function (checkbox) {
    checkbox.addEventListener('click',  function () {
        this.parentNode.parentNode.parentNode.classList.toggle("checked");
       this.parentNode.submit();
    });
});