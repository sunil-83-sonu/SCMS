function toggleDark(){
    document.body.classList.toggle("dark");
}



const menus = document.querySelectorAll(".menu");

let path = window.location.pathname;

menus.forEach(menu => {

    if(path.includes(menu.dataset.page)){
        menu.classList.add("active");
    }

});
