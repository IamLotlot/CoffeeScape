var loader = document.getElementById("preloader");

window.addEventListener("load", function(){
  loader.style.display = "none";
});

const navmenu = document.querySelector('#menu-bar');
const toggleleft = document.querySelector('.ul-left');
const toggleright = document.querySelector('.ul-right');


//Displays the menu fuction
const togglemenu = () => {
  navmenu.classList.toggle('is-active');
  toggleleft.classList.toggle('active');
  toggleright.classList.toggle('active');
}

navmenu.addEventListener('click', togglemenu);

//Close menu when clicking on a menu items
const hidemenu = () =>{
  const menubars = document.querySelector('is-active');
  if(window.innerWidth <= 700 && menubars){
    navmenu.classList.toggle('is-active');
    toggleleft.classList.remove('active');
    toggleright.classList.remove('active');
  }
}

toggleleft.addEventListener('click', hidemenu);

//Scroll to top button
let mybutton = document.getElementById("myBtn");
// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
  if (document.body.scrollTop > 250 || document.documentElement.scrollTop > 250) {
    mybutton.style.display = "block";
  } else {
    mybutton.style.display = "none";
  }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0; // For Safari
  document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
}

//Hover effect
function showHoverFunction() {
  document.getElementById("img-label1").style.display = "block";
}

//Page transition
/*window.onload = () =>{
const transition_el = document.querySelector('.transition');
const anchors = document.querySelectorAll('a');

  setTimeout(() =>{
    transition_el.classList.remove('is-active');
  }, 500);

  for (let i = 0; i < anchors.length; i++) {
    const anchor = anchors[i];

    anchor.addEventListener('click', e =>{
      e.preventDefault();
      let target = e.target.href;

      transition_el.classList.add('is-active');

      setTimeout(() =>{
        window.location.href = target;
      }, 500);
    });
  }
}*/

var cart = document.querySelector('.cart');
var openCart = document.querySelector('#open-cart');
var closeCart = document.querySelector('#close-cart');

openCart.onclick = function() {
  cart.classList.add('cart-active');
}
closeCart.onclick = function() {
  cart.classList.remove('cart-active');
}

//Cart working JS
if (document.readyState == 'loading') {
  document.addEventListener('DOMContentLoaded', ready)
} else {
  ready();
}

//Making function
function ready(){
  //Remove items from cart
  var removeCartButtons = document.getElementsByClassName('cart-remove');
  console.log(removeCartButtons);
  for (var i = 0; i < removeCartButtons.length; i++) {
    var button = removeCartButtons[i];
    button.addEventListener('click', removeCartItem);
  }
  //Quantity update
  var quantityInputs = document.getElementsByClassName('cart-quantity');
  for (var i = 0; i < quantityInputs.length; i++) {
    var input = quantityInputs[i];
    input.addEventListener('change', quantityChanged);
  }
  //Add to order list
  var addOrder = document.getElementsByClassName('shopping');
  for (var i = 0; i < addOrder.length; i++) {
    var button = addOrder[i];
    button.addEventListener('click', addOrderClicked);
  }
}

function removeCartItem(event){
  var buttonClicked = event.target;
  buttonClicked.parentElement.remove();
  updatetotal();
}

function quantityChanged(event){
  var input = event.target;
  if (isNaN(input.value) || input.value <= 0){
    input.value = 1;
  }
  updatetotal();
}

function addOrderClicked(event){
  var button = event.target;
  var shopProducts = button.parentElement.parentElement;
  var title = shopProducts.getElementsByClassName('product-name')[0].innerText;
  var price = shopProducts.getElementsByClassName('product-price')[0].innerText;
  var image = shopProducts.getElementsByClassName('product-image')[0].src;
  addProductToOrder(title, price, image);
  updatetotal();
  alert("The product '"+title+"' has been placed!");
}

function addProductToOrder(title, price, image){
  var cartOrderList = document.createElement('div');
  cartOrderList.classList.add('cart-box');
  var cartItems = document.getElementsByClassName('cart-content')[0];
  var cartItemsNames = cartItems.getElementsByClassName('cart-product-title');
  for (var i = 0; i < cartItemsNames.length; i++) {
    if (cartItemsNames[i].innerText == title) {
      alert("You have already add this product to your order");
    }
  }
  var cartBoxContent = `
    <img src="${image}" class="cart-img">
    <div class="detail-box">
      <div class="cart-product-title">${title}</div>
      <div class="cart-price">${price}</div>
      <input type="number" value="1" class="cart-quantity">
    </div>
    <i class="fa-solid fa-trash cart-remove"></i>`;
  
  cartOrderList.innerHTML = cartBoxContent;
  cartItems.append(cartOrderList);
  cartOrderList.getElementsByClassName('cart-remove')[0].addEventListener('click', removeCartItem);
  cartOrderList.getElementsByClassName('cart-quantity')[0].addEventListener('change', quantityChanged);
}

function updatetotal(){
  var cartContent = document.getElementsByClassName('cart-content')[0];
  var cartBoxes = cartContent.getElementsByClassName('cart-box');
  var total = 0;
  for (var i = 0; i < cartBoxes.length; i++){
    var cartBox = cartBoxes[i];
    var priceElement = cartBox.getElementsByClassName('cart-price')[0];
    var quantityElement = cartBox.getElementsByClassName('cart-quantity')[0];
    var price = parseFloat(priceElement.innerText.replace('P', ''));
    var quantity = quantityElement.value;
    total = total + (price * quantity);
    //If price contain centavos
    total = Math.round(total * 100) / 100;
    //document.getElementsByClassName('total-price')[0].innerText = 'P' + total;
    document.getElementsByClassName('total-price')[0].innerText = "P"+total;
  }
}

const search = () => {
  const searchbox = document.getElementById("search-item").value.toUpperCase();
  //const storeitems = document.getElementById("first-section");
  const product = document.querySelectorAll(".pro");
  const pname = document.getElementsByClassName("product-name");
  //const ptitle = document.getElementsByClassName("pro-title");
  //const pdes = document.getElementsByClassName("pro-description");

  for (var i =0; i < pname.length; i++){
    let match = product[i].getElementsByClassName("product-name")[0];

    if (match) {
      let textvalue = match.textContent || match.innerHTML

      if (textvalue.toUpperCase().indexOf(searchbox) > -1) {
        product[i].style.display = "";
      } else {
        product[i].style.display = "none";
      }
    }
  }
}

function clearsb(){
  document.getElementById('search-item').value = '';
}

//Geolocation
var x = document.getElementById("location");
function getLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(showPosition);
  } else {
    x.innerHTML = "Geolocation is not supported by this browser.";
  }
}

function showPosition(position) {
  x.innerHTML = "XY:" + position.coords.latitude + position.coords.longitude;
  alert("Locating current position successful!");
}

//Show COD method
function showCOD(){
  document.getElementById('COD').style.display = "block";
  document.getElementById('GCash').style.display = "none";
  document.getElementById('COD-Btn').style.background = "#221717";
  document.getElementById('GCash-Btn').style.background = "#E1C9A9";
  document.getElementById('COD-Btn').style.color = "white";
  document.getElementById('GCash-Btn').style.color = "#221717";
  document.getElementById('image-container').style.display = "block";
  document.getElementById('display-image').style.display = "block";
}
//Show GCASH method
function showGCash(){
  document.getElementById('COD').style.display = "none";
  document.getElementById('GCash').style.display = "block";
  document.getElementById('COD-Btn').style.background = "#E1C9A9";
  document.getElementById('GCash-Btn').style.background = "#221717";
  document.getElementById('COD-Btn').style.color = "#221717";
  document.getElementById('GCash-Btn').style.color = "white";
  document.getElementById('image-container').style.display = "block";
}

//Payment toggle
var totalp = document.getElementById('total-price').value;
var gtotal = document.getElementById('gtotal');
function showP(){
  document.getElementById('payment-container').style.display = "flex";
  //document.getElementById('gtotal').style.content = totalp;
  gtotal = ""+totalp;

};
function exitP(){
  document.getElementById('payment-container').style.display = "none";
};

//Upload image
const uploadI = document.getElementById("import-id");//input ID
const uploadT = document.getElementById("import-transaction");//input Transaction
const image = document.getElementById("display-image");//ID image container

uploadI.addEventListener("change", function(){
  const file = this.files[0];

  if (file) {
    const reader = new FileReader();
    reader.addEventListener("load", function(){
      image.setAttribute("src", this.result);
    });
    reader.readAsDataURL(file);
  }
});
uploadT.addEventListener("change", function(){
  const file = this.files[0];

  if (file) {
    const reader = new FileReader();
    reader.addEventListener("load", function(){
      image.setAttribute("src", this.result);
    });
    reader.readAsDataURL(file);
  }
});

//Payment validation
function confirmOrder(){
  //var username = document.getElementById("");
  var fullname = document.getElementById("fullname");
  var email = document.getElementById("email");
  var contact = document.getElementById("contact");
  var address = document.getElementById("address");
  var location = document.getElementById("location");

  if (fullname.value==null || fullname.value==undefined || fullname.value.trim()=="") {
    fullname.style.border = "solid red";
    alert("Full Name is empty!");
    return false;
  } if (email.value==null || email.value==undefined || email.value.trim()=="") {
    email.style.border = "solid red";
    alert("Email is empty!");
    return false;
  } if (contact.value==null || contact.value==undefined || contact.value.trim()=="") {
    contact.style.border = "solid red";
    alert("Contact Number is empty!");
    return false;
  } if (contact.value.isNaN) {
    contact.style.border = "solid red";
    alert("Contact Number must be number only!");
    return false;
  } if (address.value==null || address.value==undefined || address.value.trim()=="") {
    address.style.border = "solid red";
    alert("Address is empty!");
    return false;
  }
  fullname.style.border = "solid white";
  email.style.border = "solid white";
  contact.style.border = "solid white";
  address.style.border = "solid white";
  location.style.border = "none";
  confirm("All information after confirmation will not be editable!");
  return true;
}


function showNav(){
  var emaila = document.getElementById("email");
  var passworda = document.getElementById("password");

  if (emaila.value=="admin" && passworda.value=="admin") {
    document.getElementById('order-title').style.display = "block";
    document.getElementById('history-title').style.display = "block";
    document.getElementById('username-title').style.display = "block";
  }
}

//Toggle scroll
/*var winX = null;
var winY = null;

window.addEventListener('scroll', function () {
    if (winX !== null && winY !== null) {
        window.scrollTo(winX, winY);
    }
});

function disableWindowScroll() {
    winX = window.scrollX;
    winY = window.scrollY;
}

function enableWindowScroll() {
    winX = null;
    winY = null;
}*/
