const socket = io("http://192.168.49.123:3000");

socket.on("connect", () => {
  console.log("Ansluten! Socket ID:", socket.id);
});

socket.on("connect_error", (error) => {
  console.log("Anslutningsfel:", error.message);
});

const textInput = document.getElementById("text-input");
const form = document.getElementById("chatt-form");

form.addEventListener("submit", (e) => {
  e.preventDefault();

  console.log("Försöker skicka:", textInput.value);

  socket.emit("chat message", {
    sender: CURRENT_USER,
    content: textInput.value,
  });
  textInput.value = "";
});

socket.on("chat message", (message) => {
  renderMessage(message.sender, message.content);
});
