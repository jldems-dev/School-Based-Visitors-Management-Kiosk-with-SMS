const targetDiv = document.getElementById("show1");
const targetDiv1 = document.getElementById("show2");
const targetDiv2 = document.getElementById("show3");


const timevalue1 = document.getElementById("time1");
const timevalue2 = document.getElementById("time2");
const timevalue3 = document.getElementById("time3");
const timevalue4 = document.getElementById("time4");
const dayvalue1 = document.getElementById("day1");
const dayvalue2 = document.getElementById("day2");

const minus1 = document.getElementById("minus1");
const minus2 = document.getElementById("minus2");
const minus3 = document.getElementById("minus3");

const button1 = document.getElementById("button1");
const button2 = document.getElementById("button2");
const button3 = document.getElementById("button3");

const btn = document.getElementById("toggle1");
const btn1 = document.getElementById("toggle2");
const btn2 = document.getElementById("toggle3");

btn.onclick = function () {


  timevalue1.required;
  timevalue2.required;
  dayvalue1.required;

if (targetDiv.style.display !== "none") {
  targetDiv.style.display = "none";
} else {
  targetDiv.style.display = "block";
  button1.style.display = "none";
}
};

btn1.onclick = function () {
if (targetDiv1.style.display !== "none") {
  targetDiv1.style.display = "none";
} else {
  targetDiv1.style.display = "inline";
}
if(button2.style.display !== "none" && minus1.style.display !== "none"){
  button2.style.display = "none";
  minus1.style.display = "none";
}
};

btn2.onclick = function () {
if (targetDiv2.style.display !== "none") {
  targetDiv2.style.display = "none";
} else {
  targetDiv2.style.display = "inline";
}
if(button3.style.display !== "none" && minus2.style.display !== "none"){
  button3.style.display = "none";
  minus2.style.display = "none";
}
};

minus1.onclick = function(){
if (targetDiv.style.display !== "none") {
  targetDiv.style.display = "none";
  button1.style.display = "inline";
} else {
  targetDiv.style.display = "inline";
}

timevalue3.value = '';
timevalue4.value = '';
dayvalue2.selectedIndex = "0";
};

minus2.onclick = function(){
if (targetDiv1.style.display !== "none") {
  targetDiv1.style.display = "none";
  button2.style.display = "inline";
  minus1.style.display = "inline";
} else {
  targetDiv1.style.display = "inline";
}

};

minus3.onclick = function(){
if (targetDiv2.style.display !== "none") {
  targetDiv2.style.display = "none";
  button3.style.display = "inline";
  minus2.style.display = "inline";
} else {
  targetDiv2.style.display = "inline";
}
};