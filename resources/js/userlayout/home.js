//     document.addEventListener('DOMContentLoaded', function() {
//         const chatbotToggle = document.getElementById('chatbotToggle');
//         const chatbotWindow = document.getElementById('chatbotWindow');
//         const chatbotClose = document.getElementById('chatbotClose');
//         const chatbotInput = document.getElementById('chatbotInput');
//         const sendMessage = document.getElementById('sendMessage');
//         const chatbotMessages = document.getElementById('chatbotMessages');

//         // Toggle chatbot
//         chatbotToggle.addEventListener('click', function() {
//             chatbotWindow.classList.toggle('show');
//         });

//         chatbotClose.addEventListener('click', function() {
//             chatbotWindow.classList.remove('show');
//         });

//         // Quick questions
//         document.querySelectorAll('.quick-btn').forEach(btn => {
//             btn.addEventListener('click', function() {
//                 const question = this.getAttribute('data-question');
//                 sendUserMessage(question);
//             });
//         });

//         // Send message
//         sendMessage.addEventListener('click', function() {
//             const message = chatbotInput.value.trim();
//             if (message) {
//                 sendUserMessage(message);
//                 chatbotInput.value = '';
//             }
//         });

//         chatbotInput.addEventListener('keypress', function(e) {
//             if (e.key === 'Enter') {
//                 sendMessage.click();
//             }
//         });

//        function sendUserMessage(message) {
//     // Add user message
//     const userMsg = document.createElement('div');
//     userMsg.className = 'message user';
//     userMsg.innerHTML = `<div class="message-bubble">${message}</div>`;
//     chatbotMessages.appendChild(userMsg);

//     // Add loading indicator
//     const loadingMsg = document.createElement('div');
//     loadingMsg.className = 'message bot loading';
//     loadingMsg.innerHTML = `<div class="message-bubble">جاري الكتابة...</div>`;
//     chatbotMessages.appendChild(loadingMsg);

//     console.log(message);

//     $.ajax({
//         url: "{{ route('category.ai.chat.handle') }}",
//         type: "POST",
//         data: {
//             message: message,
//             _token: $('meta[name="csrf-token"]').attr('content')
//         },
//         success: function(response) {
//             console.log(response)
//             // Remove loading indicator
//             loadingMsg.remove();

//             // Add bot response
//             const botMsg = document.createElement('div');
//             botMsg.className = 'message bot';
//             botMsg.innerHTML = `<div class="message-bubble">${response.message}</div>`;
//             chatbotMessages.appendChild(botMsg);

//             // Scroll to bottom
//             chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
//         },
//         error: function(xhr, status, error) {
//             // Remove loading indicator
//             loadingMsg.remove();

//             // Show error message
//             const errorMsg = document.createElement('div');
//             errorMsg.className = 'message bot error';
//             errorMsg.innerHTML = `<div class="message-bubble">عذراً، حدث خطأ. حاول مرة أخرى.</div>`;
//             chatbotMessages.appendChild(errorMsg);

//             console.error('Error:', error);
//         }
//     });
// }

//     });

