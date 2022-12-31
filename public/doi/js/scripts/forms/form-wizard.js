$("#example-basic").steps({
    headerTag: "h3",
    bodyTag: "fieldset",
    transitionEffect: "slide",
    enableAllSteps: true,
    stepsOrientation: "vertical",
    labels: {
        finish: 'Submit'
    },
    onFinished: function (event, currentIndex) {
        alert("Form submitted.");
    }
});
$(".actions [href='#previous']").click(function () {
    //change the css setting of the done step
    $(".current").next("li.done").find("a").css("color", "white")
});
// add primary btn class
$('.actions a[role="menuitem"]').addClass("btn btn-primary wizard-btn");
$('.icon-tab [role="menuitem"]').addClass("glow");
$('.wizard-vertical [role="menuitem"]').removeClass("btn-primary").addClass("btn-light-primary me-0 pe-0");


// form-wizard horizontal

const prevBtns = document.querySelectorAll(".btn-prev");
const nextBtns = document.querySelectorAll(".btn-next");
const progress = document.getElementById("progress");
const formSteps = document.querySelectorAll(".form-step");
const progressSteps = document.querySelectorAll(".progress-step");

let formStepsNum = 0;

nextBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    formStepsNum++;
    updateFormSteps();
    updateProgressbar();
  });
});

prevBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    formStepsNum--;
    updateFormSteps();
    updateProgressbar();
  });
});

function updateFormSteps() {
  formSteps.forEach((formStep) => {
    formStep.classList.contains("form-step-active") &&
      formStep.classList.remove("form-step-active");
  });

  formSteps[formStepsNum].classList.add("form-step-active");
}

function updateProgressbar() {
  progressSteps.forEach((progressStep, idx) => {
    if (idx < formStepsNum + 1) {
      progressStep.classList.add("progress-step-active");
    } else {
      progressStep.classList.remove("progress-step-active");
    }
  });

  const progressActive = document.querySelectorAll(".progress-step-active");

  progress.style.width =
    ((progressActive.length - 1) / (progressSteps.length - 1)) * 100 + "%";
}

// form-wizard-default-markup 

var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form ...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  // ... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit ";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next &#10095;";
  }
  // ... and run a function that displays the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form... :
  if (currentTab >= x.length) {
    //...the form gets submitted:
    document.getElementById("wizard-form-dm").submit();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step-item markup-step-item");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class to the current step:
  x[n].className += " active";
}

// form-wizard-outlined-step

var currentTabOS = 0;
showTabOS(currentTabOS); 

function showTabOS(n) {
  var x = document.getElementsByClassName("tab-os");
  x[n].style.display = "block";
  if (n == 0) {
    document.getElementById("prevBtn-os").style.display = "none";
  } else {
    document.getElementById("prevBtn-os").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn-os").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn-os").innerHTML = "Next";
  }
  fixStepIndicatorOS(n)
}

function nextPrevOS(n) {
  var x = document.getElementsByClassName("tab-os");
  x[currentTabOS].style.display = "none";
  currentTabOS = currentTabOS + n;
  if (currentTabOS >= x.length) {
    document.getElementById("wizard-form-os").submit();
    return false;
  }
  showTabOS(currentTabOS);
}

function fixStepIndicatorOS(n) {
  var i, x = document.getElementsByClassName("step-item outline-step-item");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  x[n].className += " active";
}

// form-wizard-check-step
var currentTabCS = 0;
showTabCS(currentTabCS); 

function showTabCS(n) {
  var x = document.getElementsByClassName("tab-cs");
  x[n].style.display = "block";
  if (n == 0) {
    document.getElementById("prevBtn-cs").style.display = "none";
  } else {
    document.getElementById("prevBtn-cs").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn-cs").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn-cs").innerHTML = "Next";
  }
  fixStepIndicatorCS(n)
}

function nextPrevCS(n) {
  var x = document.getElementsByClassName("tab-cs");
  x[currentTabCS].style.display = "none";
  currentTabCS = currentTabCS + n;
  if (currentTabCS >= x.length) {
    document.getElementById("wizard-form-cs").submit();
    return false;
  }
  showTabCS(currentTabCS);
}

function fixStepIndicatorCS(n) {
  var i, x = document.getElementsByClassName("step-item check-step-item");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  x[n].className += " active";
}