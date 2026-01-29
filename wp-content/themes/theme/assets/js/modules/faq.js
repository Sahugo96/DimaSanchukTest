class FaqHandler {
  constructor() {
    this.triggers = document.querySelectorAll(".faq__item");
    if (this.triggers.length > 0) {
      this.init();
      console.log('work')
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
    trigger.querySelector('.faq__item-top').addEventListener("click", () => this.faqAccordion(trigger));
  }

  // Метод для работы аккордиона
  faqAccordion(faqItem) {
    faqItem.classList.toggle('active');
  }
}

export default FaqHandler;
