<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>

.slider-container {
  /* Add styles for the slider container if needed */
}

.slider-container .slider {
  width: 650px;
  height: 450px;
  overflow: hidden;
  border-radius: 3px;
  box-shadow: 3px 10px 15px 0px rgba(0, 0, 0, 0.4);
  margin-top: 15px;
  margin-left: 250px;
}

.slider-container .pagination-dots {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 20px;
  margin-left: 450px;
}


.slider {
  width: 650px;
  height: 450px;
  overflow: hidden;
  border-radius: 3px;
  box-shadow: 3px 10px 15px 0px rgba(0, 0, 0, 0.4);
  margin-top: 15px;
  margin-left: 250px;
}

.slider-list ul {
  display: flex;
  list-style: none;
  transition: all 1s ease;
}

img.slide {
  width: 650px;
  height: 550px;
  border-radius: 3px;
}

.pagination-dots {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 20px;
  margin-left: 450px;
}

.dot {
  width: 20px;
  height: 5px;
  border-radius: 5px;
  background-color: #808080;
}

.dot.active {
  background-color: #3DED97;
}

</style>
</head>
<body>

<div class="slider-container">
<ul class="slider-list">
      	<li><img class = "slide" src="assets/images/lareginas.jpg"></li>
      	<li><img class = "slide" src="assets/images/IMG_1720.jpeg"></li>
      	<li><img class = "slide" src="assets/images/IMG_1723.jpeg"></li>
      	<li><img class = "slide" src="assets/images/IMG_1727.jpeg"></li>
        <li><img class = "slide" src="assets/images/IMG_1716.jpeg"></li>
        <li><img class = "slide" src="assets/images/IMG_1717.jpeg"></li>
   		<li><img class = "slide"src="assets/images/IMG_1722.jpeg"></li>
      </ul>
    </div>

    <div class="pagination-dots">
      <span class="dot active"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>
  </div>
</body>
<script>
let currentSlide = 0;
startSlider();

function startSlider() {
  let imageCount = document.querySelectorAll("img");

  if (imageCount.length === 0) {
    imageCount = document.querySelectorAll("img");
    let images = document.querySelector("ul");
    images.style.transform = `translateX(-${currentSlide * 650}px)`;
    return;
  }

  let images = document.querySelector("ul");
  images.style.transform = `translateX(-${currentSlide * 650}px)`;

  let dots = document.querySelectorAll(".dot");
  dots.forEach ((dot) => {
  	dot.classList.remove("active");

  });

  dots[currentSlide].classList.add("active");

  if (currentSlide === imageCount.length - 1) {
    currentSlide = 0;
  } else {
    currentSlide++;
  }
}

setInterval(() => {
startSlider();
}, 2000);
</script>
</html> 