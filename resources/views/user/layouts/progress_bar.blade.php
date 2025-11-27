<style>
body {
  position: absolute;
  background-color: black;
  color: white;
  top: 40%;
  left: 20%;
  display: flex;
  align-items: center;
}

@import url("https://fonts.googleapis.com/css2?family=Heebo:wght@100;500&display=swap");

h1 {
  text-align: center;
  font-family: "Heebo", sans-serif;
  font-weight: 100;
  margin: 10px 20px 0 0;
  font-size: 22px;
  
}

.progress-bar {
  position: relative;
  height: 20px;
  width: 200px;
  background: white;
  border-radius: 25px;
  border: 2px solid white;
  background-color: blue;
    box-shadow: 0 0 32px blue;
}

.progress-fill {
  position: absolute;
  height: 20px;
  width: 0%;
  animation: progress-forward 3s infinite;
  background: rgb(34, 193, 195);
  background: linear-gradient(
    90deg,
    rgba(34, 193, 195, 1) 0%,
    rgba(45, 63, 253, 1) 100%
  );
  border-radius: 15px;
}

@keyframes progress-forward {
  0% {
    width: 0%;
  }
  25% {
    width: 50%;
  }
  50% {
    width: 75%;
  }
  75% {
    width: 85%;
  }
  100% {
    width: 100%;
  }
};

</style>
<h1>Loading...</h1>
<div class="progress-bar" >
  <div class="progress-fill"></div>
</div>

