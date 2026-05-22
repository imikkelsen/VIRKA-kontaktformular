document.addEventListener('DOMContentLoaded', function(){
    
const dropdown=document.querySelector('.virka-dropdown');
if(dropdown){

const button=dropdown.querySelector('.virka-dropdown-toggle');
button.addEventListener('click', function(){
dropdown.classList.toggle('open');

});

}

});