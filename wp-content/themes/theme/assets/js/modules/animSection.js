class animSection {
  constructor() {
    this.triggers = document.querySelectorAll(".anim-section");
    if (this.triggers.length > 0) {
      this.init();
    }
  }

  init() {
    const sections = document.querySelectorAll(".anim-section");
    
    sections.forEach(section => {
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach(entry => {

            
              // Проверяем, что пересечение больше или равно 45%
              if (entry.intersectionRatio >= 0.45) {
                console.log('45% секции видно!');
                // Ваши действия при достижении порога
                section.classList.add('anim');
                
                // Отключаем наблюдение после срабатывания (опционально)
                observer.unobserve(section);
              }
          });
        },
        {
          threshold: 0.5, // Порог срабатывания
          rootMargin: '0px', // Можно добавить отступы
          root: null // Отслеживаем относительно viewport
        }
      );

      // Начинаем наблюдение
      observer.observe(section);
    });
  }
}

export default animSection;
