class FileInputDisplay {
  constructor(inputSelector) {
    this.inputElement = document.querySelector(inputSelector);
    if (this.inputElement) {
      this.init();
      console.log("work");
    }
  }

  init() {
    this.inputElement.addEventListener(
      "change",
      this.handleFileChange.bind(this)
    );
  }

  handleFileChange(event) {
    const file = event.target.files[0];

    if (event.target.files[0].size > 3145728) {
      // Ограничение размера файла до 3МБ: 1024 * 1024 * 3
      alert("Размер файла превышен, выберите файл меньше 3МБ.");
      this.value = "";
    } else {
      // Удаляем предыдущий элемент с названием файла, если он есть
      // let previousFileInfo = this.inputElement.nextElementSibling;
      let previousFileInfo = this.inputElement
        .closest(".form")
        .querySelector(".file-name-display");

      if (
        previousFileInfo &&
        previousFileInfo.classList.contains("file-name-display")
      ) {
        this.removeFileNameDisplay(previousFileInfo);
      }

      if (file) {
        this.displayFileName(file.name);
      }
    }
  }

  displayFileName(fileName) {
    const fileNameDisplay = document.createElement("span");
    fileNameDisplay.classList.add("file-name-display");
    fileNameDisplay.innerHTML = `<span><span>Успешно</span> ${fileName}</span>  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
  <path d="M22 11.5799V12.4999C21.9988 14.6563 21.3005 16.7545 20.0093 18.4817C18.7182 20.2088 16.9033 21.4723 14.8354 22.0838C12.7674 22.6952 10.5573 22.6218 8.53447 21.8744C6.51168 21.1271 4.78465 19.746 3.61096 17.9369C2.43727 16.1279 1.87979 13.9879 2.02168 11.8362C2.16356 9.68443 2.99721 7.63619 4.39828 5.99694C5.79935 4.35768 7.69279 3.21525 9.79619 2.74001C11.8996 2.26477 14.1003 2.4822 16.07 3.35986" stroke="#1E674C" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M22 4.5L12 14.51L9 11.51" stroke="#1E674C" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>`;

    // Вставляем элемент после input
    this.inputElement.closest(".form__label").after(fileNameDisplay);

    // Находим и привязываем обработчик события к кнопке "close"
    const closeButton = fileNameDisplay.querySelector(".close");
    if (closeButton) {
      closeButton.addEventListener(
        "click",
        this.handleCloseButtonClick.bind(this)
      );
    }
  }

  handleCloseButtonClick(event) {
    const closeButton = event.target;
    const fileNameDisplay = closeButton.closest(".file-name-display");

    if (fileNameDisplay) {
      // Находим родительский .form__label (предполагаем такую структуру)
      const formAll = fileNameDisplay.closest(".form");
      if (formAll) {
        // Очищаем значение input внутри .form__label
        const fileInput = formAll.querySelector(
          'input.form__input--file[type="file"]'
        );
        if (fileInput) {
          fileInput.value = "";
        }
      }
      // Удаляем сам span с названием файла и кнопкой "close"
      this.removeFileNameDisplay(fileNameDisplay);
    }
  }

  removeFileNameDisplay(elementToRemove) {
    if (elementToRemove) {
      elementToRemove.remove();
    }
  }
}

const fileDisplay = new FileInputDisplay('input[type="file"]'); // Укажите селектор вашего input
// Или, если у вашего input есть ID:
// const fileDisplay = new FileInputDisplay('#uploadFile');
