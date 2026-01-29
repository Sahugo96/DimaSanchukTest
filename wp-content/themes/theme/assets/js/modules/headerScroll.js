// class HeaderScroll {
//   constructor() {
//     this.triggers = document.querySelector(".header");
//     if (this.triggers.length > 0) {
//       this.init();
//       console.log("work");
//     }
//   }

//   init() {
//     document
//       .querySelector(".header__burger")
//       .addEventListener("click", function () {
//         console.log(2);
//       });
//   }
// }



class HeaderScroll {
  constructor() {
    this.triggers = document.querySelectorAll(".header__burger");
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
    trigger.addEventListener("click", () => this.burgerMenuOpen(trigger));
    
    
    document
      .querySelectorAll(".header__menu-list .menu-item a").forEach(element => {
        element.addEventListener("click", function () {
          document.querySelector(".header").classList.remove("active");
          document.body.classList.remove("lock");
        });
      });

    document
      .querySelector(".form__notice-close")
      .addEventListener("click", function () {
        console.log(document.querySelector("*[data-sent='true']"));
        
        document.querySelector("*[data-sent='true']").dataset.sent = '';
        document.body.classList.remove("lock");
      });
      

    document
      .querySelector(".header__close")
      .addEventListener("click", function () {
        document.querySelector(".header").classList.remove("active");
        document.body.classList.remove("lock");
      });
    document
      .querySelector(".header__inner")
      .addEventListener("click", function (e) {
        if (e.target != document.querySelector(".header__inner-wrapper")) {
          if (!e.target.closest(".header__wrapper")) {
            document.querySelector(".header").classList.remove("active");
            document.body.classList.remove("lock");
          }
        }
      });
  }

  // Метод для работы аккордиона
  burgerMenuOpen(trigger) {
    document.querySelector(".header").classList.add("active");
    document.body.classList.add("lock");
  }
}

export default HeaderScroll;
