const navbar = document.querySelector('#navbar');

window.addEventListener('scroll', ()=>{
    if(window.scrollY > 0){
        navbar.classList.remove('short-nav');
        navbar.classList.add('big-nav');
    }else{
        navbar.classList.add('short-nav');
        navbar.classList.remove('big-nav');
    }
})

// numeri

let numbers = document.querySelectorAll('.number');
// nodeList array-like
let first_number = document.querySelector('#first_number');
let second_number = document.querySelector('#second_number');
let third_number = document.querySelector('#third_number');

function increment_number(n, element){
    let counter = 0;
    let interval = setInterval(() => {
        if(counter < n){
            counter++;
            element.innerText = counter;
        }else{
            clearInterval(interval);
        }
    }, 1);
}

let observer = new IntersectionObserver((entries)=>{
    entries.forEach((entry)=>{
        if(entry.isIntersecting){
        increment_number(1000, first_number);
        increment_number(1500, second_number);
        increment_number(200, third_number);
    }
});
});

if(first_number){
    observer.observe(first_number);
}

let btn_custom = document.querySelector('.btn_custom');
btn_custom.addEventListener('click', ()=>{
    btn_custom.style.backgroundColor = "white";
    btn_custom.style.color = "black";
})