let form = document.getElementsByTagName("form")[0];
form.addEventListener("submit", (e) => {
  e.preventDefault();
  alert("Form Submitted!");
});
function message(){
    var nom = document.getElementById('nom');
    var num = document.getElementById('num');
    var date = document.getElementById('date');
    var cvc = document.getElementById('cvc');
    const success = document.getElementById('success');
    const danger = document.getElementById('danger');

    if(nom.value === '' || num.value === '' || date.value === '' || cvc.value === ''){
        danger.style.display = 'block';
    }
    else{
        setTimeout(() => {
            nom.value = '';
            num.value = '';
            date.value = '';
            cvc.value = '';
        }, 2000);

        success.style.display = 'block';
    }


    setTimeout(() => {
        danger.style.display = 'none';
        success.style.display = 'none';
    }, 4000);

}