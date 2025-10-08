// --- 1. Récupérer les éléments HTML ---
const chatbox = document.getElementById("chatbox");
const input = document.getElementById("userInput");
const send = document.getElementById("send");
// --- 2. Fonction pour ajouter un message ---
function addMessage(message, sender) {
  chatbox.innerHTML += `<p class="${sender}">${message}</p>`;
  chatbox.scrollTop = chatbox.scrollHeight; // scroll auto
}
// --- 3. Quand on clique sur Envoyer ---
send.onclick = function() {
  // a) Récupérer le texte de l'utilisateur
  let userText = input.value.toLowerCase().trim();
  // b) Si c'est vide, on arrête
  if (userText === "") return;
  // c) Afficher la question de l'utilisateur
  addMessage(userText, "user");
  input.value = ""; // vider le champ
  // d) Réponse par défaut
  let botResponse = "🤔 Désolé, je n’ai pas compris. Essaie 'loyer', 'annuaire' ou 'tâches'.";
  // e) Vérifier les mots-clés
  if (userText.includes("loyer")) {
    botResponse = "🏠 Projet 'Gestion des loyers' : un site web pour gérer les logements (PHP/MySQL).";
  }
  else if (userText.includes("annuaire")) {
    botResponse = "📞 Projet 'Annuaire téléphonique' : application PHP/MySQL pour gérer des contacts.";
  }
  else if (userText.includes("tâche") || userText.includes("todo")) {
    botResponse = "📝 Projet 'To-Do List' : une application pour organiser ses tâches.";
  }
  else if (userText.includes("bonjour") || userText.includes("salut")) {
    botResponse = "👋 Bonjour ! Tu veux que je te parle de quel projet ?";
  }
  else if (userText.includes("merci")) {
    botResponse = "Avec plaisir 😃 !";
  }
  // f) Afficher la réponse du bot
  addMessage(botResponse, "bot");
};