////////////////////////////////Mustafa Gamal////////////////////////
$(document).ready(function(){
// $(".").hide(); // Commented out - invalid selector
});
////////////////////////////////Mustafa Gamal////////////////////////
$(document).ready(function()//by Mustafa Gamal
{
var imageUrlwhite = "../material/bg-white.png";
var imageUrldark = "../material/bg-dark.png";
var coverUrldark = "../material/dark.png";
$('input[type="checkbox"]').click(function()
{
if($(this).prop("checked") == true)
{
$('.navbar-toggler').attr('style', 'background-color: silver');
$('body').attr('style', 'background-color: #fff');
$("body").css("background-image", "url(" + imageUrlwhite + ")");
$('nav ul li a').attr('style', 'color:#444  !important');
$('nav ul li span').attr('style', 'color:#444  !important');
$('.col-sm li').attr('style', 'color:#fff  !important');
$('.Upper-bar .col-sm li').attr('style', 'color:#444  !important');
$('.titleabout').attr('style', 'color: #444');//by Mustafa Gamal
$('.fristlist').attr('style', 'color:#444  !important');
$('.centerwork .information').attr('style', 'color:#fff  !important');
$('.right p').attr('style', 'color:black  !important');
$('.right').attr('style', 'background-image: radial-gradient(circle farthest-corner at center, #3C4B57 0%, #c7c7c7 100%)');
$('.joinus h1').attr('style', 'color:black  !important');
$('.besttitle h1').attr('style', 'color:#444  !important');
$('.global-section h1').attr('style', 'color:#444  !important');
$('.global-section .box-download h1').attr('style', 'color:#fff  !important');
$('.titletop h1').attr('style', 'color:#444  !important');
$('.cpsranktitle h2').attr('style', 'color:#444  !important');
$('.dataevent li').attr('style', 'color:#444  !important');
$('.dec').attr('style', 'color:#444  !important');
$('.comments p').attr('style', 'color:black  !important');
$('.comments a').attr('style', 'color:black  !important');
$('.comments1 input[type="text"]').attr('style', 'color:black  !important');

}
else if($(this).prop("checked") == false)
{
$('body').attr('style', 'background-color: #1c262b');
$("body").css("background-image", "url(" + imageUrldark + ")");
$('nav ul li a').attr('style', 'color:#fff  !important');
$('nav ul li span').attr('style', 'color:444  !important');
$('.col-sm li').attr('style', 'color:#fff  !important');
$('.titleabout').attr('style', 'color: #fff');
$('.fristlist').attr('style', 'color:#fff  !important');
$('.centerwork .information').attr('style', 'color:silver  !important');
$('.right p').attr('style', 'color:#fff  !important');
$('.right').attr('style', 'background-image: radial-gradient(circle farthest-corner at center, #3C4B57 0%, #1C262B 100%)');
$('.joinus h1').attr('style', 'color:#fff  !important');
$('.besttitle h1').attr('style', 'color:silver  !important');
$('.global-section h1').attr('style', 'color:#fff  !important');
$('.global-section .box-download h1').attr('style', 'color:#fff  !important');
$('.titletop h1').attr('style', 'color:#fff  !important');
$('.cpsranktitle h2').attr('style', 'color:silver  !important');
$('.dataevent li').attr('style', 'color:#fff  !important');
$('.dec').attr('style', 'color:#fff  !important');
$('.comments p').attr('style', 'color:#fff  !important');
$('.comments a').attr('style', 'color:#fff  !important');
$('.comments1 input[type="text"]').attr('style', 'color:#fff  !important');


}
});
});
////////////////////////////////Mustafa Gamal Scorll////////////////////////
$(document).ready(function(){       
$(".featured-box,.centerwork").hide();
});
$(window).bind('scroll', function(){
if($(this).scrollTop() >= 3) {
$('.featured-box,.centerwork').fadeIn(2000);
}
});
//Get the button:
mybutton = document.getElementById("myBtn");
// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};
function scrollFunction() {
if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
mybutton.style.display = "block";
} else {
mybutton.style.display = "none";
}
}
// When the user clicks on the button, scroll to the top of the document
function topFunction() {
document.body.scrollTop = 0; // For Safari
document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
window.scrollTo({top: 5, behavior: 'smooth'});
}
/* When the user clicks on the button,
toggle between hiding and showing the dropdown content */
function myFunction() {
document.getElementById("myDropdown").classList.toggle("show");
}
// Close the dropdown menu if the user clicks outside of it
window.onclick = function(event) {
if (!event.target.matches('.dropbtn')) {
var dropdowns = document.getElementsByClassName("dropdown-content");
var i;
for (i = 0; i < dropdowns.length; i++) {
var openDropdown = dropdowns[i];
if (openDropdown.classList.contains('show')) {
openDropdown.classList.remove('show');
}
}
}
}
$('.count').each(function () {
$(this).prop('Counter',0).animate({
Counter: $(this).text()
}, {
duration: 2000,
easing: 'swing',
step: function (now) {
$(this).text(Math.ceil(now));
}
});
});
