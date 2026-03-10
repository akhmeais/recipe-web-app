//REVIEW//
document.addEventListener("DOMContentLoaded", function () {
  // Show the popup when page loads
  const popup = document.querySelector(".review-popup");
  popup.classList.add("active");

  // Handle close button
  const closeBtn = document.querySelector(".close");
  closeBtn.addEventListener("click", function () {
    popup.classList.remove("active");
    setTimeout(() => {
      window.history.back();
    }, 300); // Wait for animation to complete
  });

  // Handle rating slider
  const ratingSlider = document.getElementById("rating-slider");
  const ratingValue = document.getElementById("rating-value");
  const stars = document.querySelectorAll(".star");

  ratingSlider.addEventListener("input", function () {
    const value = parseInt(this.value);
    ratingValue.textContent = value;

    // Update stars
    stars.forEach((star, index) => {
      if (index < value) {
        star.classList.add("active");
      } else {
        star.classList.remove("active");
      }
    });
  });

  // Handle form submission
  const form = document.getElementById("review-form");
  form.addEventListener("submit", function (e) {
    const rating = parseInt(ratingSlider.value);
    const review = document.getElementById("review-text").value.trim();

    if (rating === 0 || review === "") {
      e.preventDefault();
      alert("Please provide both a rating and a review.");
    }
  });
});

document.addEventListener("DOMContentLoaded", () => {
  // Находим кнопку с классом close-button
  const closeBtn = document.querySelector(".close-button");
  const popup = document.querySelector(".review-popup"); // Если используется popup, добавляем его

  if (!closeBtn) {
    console.error("Close button not found!");
    return;
  }

  // Обработчик клика на кнопку
  closeBtn.addEventListener("click", () => {
    if (popup) {
      popup.classList.remove("active"); // Убираем активный класс у popup
    }
    // Возврат на предыдущую страницу через небольшой таймаут
    setTimeout(() => {
      window.history.back();
    }, 300); // Ждем 300 мс для завершения анимации
  });
});
function passwordValidation(stop) {
  const password1 = document.querySelector("#password1");
  const password2 = document.querySelector("#password2");

  if (password1.value == password2.value) {
    password1.parentNode.parentNode.classList.remove("error");
    password2.parentNode.parentNode.classList.remove("error");
  } else {
    stop.preventDefault();
    password1.parentNode.parentNode.classList.add("error");
    password2.parentNode.parentNode.classList.add("error");
  }
}
function initForm() {
  const form = document.querySelector("body form");
  form.addEventListener("submit", passwordValidation);
}

document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("search_email");
  const searchButton = document.getElementById("search_button");
  const userList = document.getElementById("user_list");
  const resultsDiv = document.getElementById("results");

  searchButton.addEventListener("click", function () {
    filterUsers();
  });

  function filterUsers() {
    const query = searchInput.value.trim().toLowerCase();
    const users = userList.querySelectorAll("li");

    let matchFound = false;

    users.forEach((user) => {
      const email = user.dataset.email.toLowerCase();
      if (email.includes(query)) {
        user.style.display = "list-item";
        matchFound = true;
      } else {
        user.style.display = "none";
      }
    });

    if (!matchFound) {
      resultsDiv.innerHTML = "<p>No users found with this email.</p>";
    } else {
      resultsDiv.innerHTML = "";
    }
  }
});
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");
  const messageDiv = document.getElementById("message");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("", {
      method: "POST",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        messageDiv.style.color = data.success ? "green" : "red";
        messageDiv.textContent = data.message;

        if (data.success) {
          setTimeout(() => {
            window.location.href = data.redirect;
          }, 1000);
        }
      })
      .catch((error) => {
        console.error("Chyba:", error);
        messageDiv.style.color = "red";
        messageDiv.textContent = "Chyba serveru. Zkuste to později.";
      });
  });
});
