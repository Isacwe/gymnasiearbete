const socket = io("http://192.168.49.123:3000");

socket.on("connect", () => {
  console.log("Ansluten! Socket ID:", socket.id);
});

socket.on("connect_error", (error) => {
  console.log("Anslutningsfel:", error.message);
});

const textInput = document.getElementById("text-input");
const form = document.getElementById("chatt-form");

/*form.addEventListener("submit", async (e) => {
  e.preventDefault();

  const message = textInput.value.trim();

  if (message == "") return;

  const formData = new FormData();
  formData.append("message", message);

  try {
    const response = await fetch("saveMessage.php", {
      method: "POST",
      body: formData,
    });

    if (!response.ok) {
      throw new Error(await response.text());
    }

    socket.emit("chat message", {
      sender: CURRENT_USER,
      content: message,
    });
    textInput.value = "";
  } catch (error) {
    console.error("Kunde inte spara:", error);
  }
});
*/
form.addEventListener("submit", async (e) => {
  e.preventDefault();

  console.log("Formuläret skickades!");

  const message = textInput.value.trim();

  if (message == "") return;

  const formData = new FormData();
  formData.append("message", message);

  try {
    console.log("Försöker spara i PHP...");

    const response = await fetch("saveMessage.php", {
      method: "POST",
      body: formData,
    });

    console.log("PHP-status:", response.status);

    const result = await response.text();
    console.log("PHP-svar:", result);

    if (!response.ok) {
      throw new Error(result);
    }

    socket.emit("chat message", {
      sender: CURRENT_USER,
      content: message,
    });

    textInput.value = "";
  } catch (error) {
    console.error("Kunde inte spara:", error);
  }
});
socket.on("chat message", (message) => {
  renderMessage(message.sender, message.content);
});
async function loadMessages() {
  try {
    const response = await fetch("getMessage.php");

    console.log("PHP-status:", response.status);

    const result = await response.text();
    console.log("PHP-svar:", result);

    const messages = JSON.parse(result);

    messages.forEach((message) => {
      renderMessage(message.Displayname, message.Content);
    });
  } catch (error) {
    console.error("Fel vid hämtning:", error);
  }
}
loadMessages();
