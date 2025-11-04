function generateDog() {
    const code = document.getElementById("codeInput").value.trim();
    const result = document.getElementById("dogResult");
  
    if (code === "" || isNaN(code)) {
      result.innerHTML = "<p>Please enter a valid HTTP code 🐾</p>";
      return;
    }
  
    const url = `https://http.dog/${code}.jpg`;
    result.innerHTML = `
      <img src="${url}" alt="HTTP Dog ${code}" 
           onerror="this.src='https://http.dog/404.jpg'">
      <p>HTTP Status: ${code}</p>
    `;
  }
  