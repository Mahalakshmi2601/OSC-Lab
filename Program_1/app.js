let image = ["./Assets/img_1.jpg", "./Assets/img_2.avif", "./Assets/img_3.jpg"];
let slide = document.getElementById("Slideshow");
let index = 0;

let channgeImage = () => {
  index++;
  if (index >= image.length) {
    index = 0;
  }
  slide.src = image[index];
};
setInterval(channgeImage, 2000);