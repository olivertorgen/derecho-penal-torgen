const faq = [
  { q: "detiene la policía", a: "Mantené la calma. Tenés derecho a guardar silencio y pedir un abogado. No firmes nada sin asesoría." },
  { q: "hurto", a: "El hurto no implica violencia; el robo sí. Ambos están en el Código Penal Argentino." },
  { q: "denuncia", a: "Podés denunciar en la comisaría o en la Fiscalía más cercana." },
  { q: "violencia de género", a: "Llamá gratis al 144. Es una línea nacional, confidencial y disponible las 24 hs." },
  { q: "abogado defensor", a: "Podés pedir asistencia de un defensor público en el Ministerio Público de tu provincia." }
];

document.querySelector('#chat-form').addEventListener('submit', e => {
  e.preventDefault();
  const input = document.querySelector('#user-input');
  const message = input.value.trim();
  if (!message) return;
  input.value = '';

  const chatBox = document.querySelector('#chat-box');
  chatBox.innerHTML += `<div class="user-msg">👤 ${message}</div>`;

  let found = faq.find(item => message.toLowerCase().includes(item.q));
  let reply = found ? found.a : "No tengo esa información, pero te recomiendo comunicarte con un abogado o defensor público.";
  
  chatBox.innerHTML += `<div class="bot-msg">⚖️ ${reply}</div>`;
  chatBox.scrollTop = chatBox.scrollHeight;
});
