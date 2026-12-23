function toggleMenu() {
    document.getElementById("side-menu").classList.toggle("open");
}

document.querySelectorAll('#side-menu a').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById("side-menu").classList.remove("open"); 
    });
});
reloadprice()
function reloadprice(){
    if(!Number.isNaN(parseFloat(localStorage.getItem("total")))){
        document.getElementById("total").textContent = localStorage.getItem("total") + "€";}
    else {
       document.getElementById("total").textContent = "0€"; 
    }
}