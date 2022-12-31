// for nav-tabs-secondary
var tabs = $('.nav-tabs-secondary');
var selector = $('.nav-tabs-secondary').find('a').length;

var activeItem = tabs.find('.active');
var activeWidth = activeItem.innerWidth();
$(".selector").css({
	"left": activeItem.position.left + "px", 
	"width": activeWidth + "px"
});

$(".nav-tabs-secondary").on("click","a",function(e){
	e.preventDefault();
	$('.nav-tabs-secondary a').removeClass("active");
	$(this).addClass('active');
	var activeWidth = $(this).innerWidth();
	var itemPos = $(this).position();
	$(".selector").css({
		"left":itemPos.left + "px", 
		"width": activeWidth + "px"
	});
});

// for nav-tabs-tertiary
var tabs = $('.nav-tabs-tertiary');
var selector = $('.nav-tabs-tertiary').find('a').length;

var activeItem = tabs.find('.active');
var activeWidth = activeItem.innerWidth();
$(".selector-tertiary").css({
	"left": activeItem.position.left + "px", 
	"width": activeWidth + "px"
});

$(".nav-tabs-tertiary").on("click","a",function(e){
	e.preventDefault();
	$('.nav-tabs-tertiary a').removeClass("active");
	$(this).addClass('active');
	var activeWidth = $(this).innerWidth();
	var itemPos = $(this).position();
	$(".selector-tertiary").css({
		"left":itemPos.left + "px", 
		"width": activeWidth + "px"
	});
});

// for nav-tabs-quinary
var tabs = $('.nav-tabs-quinary');
var selector = $('.nav-tabs-quinary').find('a').length;

var activeItem = tabs.find('.active');
var activeWidth = activeItem.innerWidth();
$(".selector-quinary").css({
	"left": activeItem.position.left + "px", 
	"width": activeWidth + "px"
});

$(".nav-tabs-quinary").on("click","a",function(e){
	e.preventDefault();
	$('.nav-tabs-quinary a').removeClass("active");
	$(this).addClass('active');
	var activeWidth = $(this).innerWidth();
	var itemPos = $(this).position();
	$(".selector-quinary").css({
		"left":itemPos.left + "px", 
		"width": activeWidth + "px"
	});
});

// for nav-tabs-quinary
var tabs = $('.nav-tabs-senary');
var selector = $('.nav-tabs-senary').find('a').length;

var activeItem = tabs.find('.active');
var activeWidth = activeItem.innerWidth();
$(".selector-senary").css({
	"left": activeItem.position.left + "px", 
	"width": activeWidth + "px"
});

$(".nav-tabs-senary").on("click","a",function(e){
	e.preventDefault();
	$('.nav-tabs-senary a').removeClass("active");
	$(this).addClass('active');
	var activeWidth = $(this).innerWidth();
	var itemPos = $(this).position();
	$(".selector-senary").css({
		"left":itemPos.left + "px", 
		"width": activeWidth + "px"
	});
});
