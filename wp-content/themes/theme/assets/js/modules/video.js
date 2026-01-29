class VideoActive {
  constructor() {
    this.triggers = document.querySelectorAll(".video");
    if (this.triggers.length > 0) {
      this.init();
      console.log("work");
    }
  }

  init() {
    const video = document.querySelector(".video")

    this.triggers.forEach((trigger) => {
      if (video) {
        this.addTriggerListener(trigger); // Привязываем событие открытия
      }
    });
  }

  // Добавляем обработчик открытия на триггер
  addTriggerListener(trigger) {
    trigger.addEventListener("click", () => this.videoPlay(trigger));
  }

  // Метод для открытия модального окна
  videoPlay(video) {
      if (document.fullscreenElement != video.querySelector('.video__iframe')) {
        if (video.querySelector('.video__iframe').paused) {
          if (!video.classList.contains("active")) {
            video.classList.add("active");
            video.querySelector('.video__iframe').play();
          }
        } else {
          video.classList.remove("active");
        }
      } else {
      }
  }
}

export default VideoActive;
