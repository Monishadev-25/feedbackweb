document.addEventListener("DOMContentLoaded", function () {
  const forms = document.querySelectorAll(".custom-feedback-form");

  forms.forEach(formDiv => {
    const formId = formDiv.getAttribute("data-form-id") || "default-form";

    const formHTML = `
      <form id="form-${formId}" class="feedback-form-inner">
        <label for="comment">Your Feedback:</label><br/> 
        <textarea id="comment-${formId}" name="comment" rows="4" cols="50" required></textarea><br/>

        <label>Rating:</label><br/>
        <span>
          ${[1, 2, 3, 4, 5].map(i =>
            `<label><input type="radio" name="rating" value="${i}" required>${i}</label>`
          ).join(" ")}
        </span><br/><br/>

        <button type="submit">Submit</button>
      </form>
    `;

    formDiv.innerHTML = formHTML;

    const formEl = document.getElementById(`form-${formId}`);
    formEl.addEventListener("submit", function (e) {
      e.preventDefault();
      const comment = formEl.querySelector("textarea").value;
      const rating = formEl.querySelector("input[name='rating']:checked")?.value;
      const baseUrl = window.APP_BASE_URL;

      fetch(`http://feedback.com/api/feedback/submit`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content
          },
          body: JSON.stringify({
            comment,
            rating,
            form_id: formId
          })
        })
        .then(async res => {
          const data = await res.json();
          if (!res.ok) throw new Error(data.message || "Request failed");
          formDiv.innerHTML = `<p>✅ ${data.message || "Thank you for your feedback!"}</p>`;
        })
        .catch(err => {
          console.error("Feedback Submit Error:", err);
          formDiv.innerHTML = `<p>❌ Failed to submit feedback. Please try again.</p>`;
        });
    });
  });
});
