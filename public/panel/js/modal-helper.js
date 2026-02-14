// // $(document).ready(function ($) {
// //     $('#openmodal').click(function (e) { 
// //         e.preventDefault();
// //         // $('#modalTest').removeClass('hidden').addClass('open');
// //         $('#modaltest').addClass('open');
// //     });
// //     $(document).on('click', function(e){
// //         const $modal = $('#modaltest');
// //         const $modalContent = $modal.find('> div:last-child');

// //         if (!$modalContent.is(e.target) && $modalContent.has(e.target).length === 0) {
// //             $modal.removeClass('open');
// //         }
// //     });

// //     $('#modaltest').click(function(e) {
// //         e.stopPropagation();
// //     });
    
// //     $('#modaltest').find('button:contains("بستن"), [aria-label="close"]').click(function() {
// //         $('#modaltest').removeClass('open');
// //     });
// // });


// document.addEventListener('DOMContentLoaded', function() {
//     // گرفتن المنت‌ها
//     const openModalBtn = document.getElementById('openmodal');
//     const modal = document.getElementById('modaltest');
    
//     // اگر المنت‌ها وجود ندارن، خارج شو
//     if (!openModalBtn || !modal) {
//         console.error('Modal elements not found!');
//         return;
//     }
    
//     // باز کردن مودال
//     openModalBtn.addEventListener('click', function(e) {
//         e.preventDefault();
//         modal.classList.add('open');
//     });
    
//     // بستن مودال با کلیک خارج
//     document.addEventListener('click', function(e) {
//         // فقط وقتی مودال بازه این منطق رو اجرا کن
//         if (modal.classList.contains('open')) {
//             // گرفتن آخرین div فرزند مستقیم مودال
//             const modalChildren = modal.children;
//             const lastChild = modalChildren[modalChildren.length - 1];
            
//             // اگر کلیک روی lastChild نبود و داخل lastChild هم نبود
//             if (lastChild && !lastChild.contains(e.target) && e.target !== lastChild) {
//                 modal.classList.remove('open');
//             }
//         }
//     });
    
//     // جلوگیری از بستن وقتی روی خود مودال کلیک می‌کنی
//     modal.addEventListener('click', function(e) {
//         e.stopPropagation();
//     });
    
//     // بستن با دکمه‌های "بستن" یا [aria-label="close"]
//     const closeButtons = modal.querySelectorAll('button');
//     closeButtons.forEach(function(button) {
//         // چک کن آیا متن دکمه شامل "بستن" هست یا aria-label="close" داره
//         if (button.textContent.includes('بستن') || button.getAttribute('aria-label') === 'close') {
//             button.addEventListener('click', function() {
//                 modal.classList.remove('open');
//             });
//         }
//     });
// });