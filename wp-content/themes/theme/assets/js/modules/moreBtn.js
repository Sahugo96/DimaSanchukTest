class MoreBtn {
  constructor() {
    this.triggers = document.querySelectorAll(".more");
    if (this.triggers.length > 0) {
      this.init();
    }
  }

  init() {
    this.triggers.forEach((trigger) => {
      if (trigger) {
        this.addTriggerListener(trigger); // Привязываем триггер
      }
    });
  }

  // Добавляем обработчик открытия на триггер
  addTriggerListener(trigger) {
    trigger.addEventListener("click", () => this.moreBtn(trigger));
  }

  moreBtn(faqItem) {
    document.querySelector('.items').classList.toggle('active');
  }
}

export default MoreBtn;
