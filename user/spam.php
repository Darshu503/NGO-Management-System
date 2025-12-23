
/* new hero section end */

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

body {
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  background: #000;
  color: #fff;
}

/* Hero Section */
.hero {
  position: relative;
  width: 100vw;
  height: 100vh;
  overflow: hidden;
  margin: 0;
  padding: 0;
}

.slides {
  height: 100%;
  width: 100%;
  position: relative;
}

.slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100vw;              /* Force full viewport width */
  height: 100vh;             /* Force full viewport height */
  background-size: cover;    /* Image covers entire area */
  background-position: center;
  background-repeat: no-repeat;
  opacity: 0;
  transform: scale(1.05);    /* Slight zoom for smooth transition */
  transition: opacity 1s ease, transform 2s ease;
}


.slide.active {
  opacity: 1;
  transform: scale(1);
  z-index: 2;
}

.overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  z-index: 1;
}

.hero-content {
  position: relative;
  z-index: 2;
  top: 50%;
  transform: translateY(-50%);
  padding-left: 10%;
  max-width: 700px;
}

.small-text {
  color: #fcb045;
  font-weight: 600;
  letter-spacing: 1px;
  margin-bottom: 1rem;
}

.hero-content h1 {
  font-size: 3rem;
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 1rem;
}

.description {
  color: #ccc;
  font-size: 1rem;
  margin-bottom: 2rem;
}

.buttons {
  display: flex;
  gap: 1rem;
}

.btn {
  display: inline-block;
  padding: 0.8rem 1.8rem;
  border-radius: 50px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn.primary {
  background: #fcb045;
  color: #000;
}

.btn.primary:hover {
  background: #ffa600;
}

.btn.secondary {
  border: 2px solid #fff;
  color: #fff;
}

.btn.secondary:hover {
  background: #fff;
  color: #000;
}

.nav-arrows {
  position: absolute;
  top: 50%;
  width: 100%;
  display: flex;
  justify-content: space-between;
  z-index: 3;
  padding: 0 2rem;
  transform: translateY(-50%);
}

.nav-arrows button {
  background: rgba(255, 255, 255, 0.2);
  border: none;
  border-radius: 50%;
  width: 45px;
  height: 45px;
  cursor: pointer;
  transition: 0.3s;
}

.nav-arrows button:hover {
  background: #fcb045;
}

.arrow {
  display: inline-block;
  border: solid white;
  border-width: 0 3px 3px 0;
  padding: 7px;
}

.left {
  transform: rotate(135deg);
}

.right {
  transform: rotate(-45deg);
}
/* Hero Section End */