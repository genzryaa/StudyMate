/* assets/js/help.js */

document.addEventListener('DOMContentLoaded', function() {
    
    const accordions = document.querySelectorAll('.accordion-item');

    accordions.forEach(item => {
        const header = item.querySelector('.accordion-header');
        
        header.addEventListener('click', () => {
            // 1. Toggle Active Class
            item.classList.toggle('active');
            
            // 2. Handle Slide Animation
            const content = item.querySelector('.accordion-content');
            if (item.classList.contains('active')) {
                content.style.maxHeight = content.scrollHeight + "px";
            } else {
                content.style.maxHeight = 0;
            }

            // 3. (Optional) Close others when one opens
            // Uncomment below if you want only one open at a time
            /*
            accordions.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                    otherItem.querySelector('.accordion-content').style.maxHeight = 0;
                }
            });
            */
        });
    });
});

// Live Search Function
function filterFAQs() {
    const input = document.getElementById('faqSearch');
    const filter = input.value.toUpperCase();
    const list = document.getElementById('faqList');
    const items = list.getElementsByClassName('accordion-item');

    for (let i = 0; i < items.length; i++) {
        const header = items[i].querySelector('.accordion-header span');
        const textValue = header.textContent || header.innerText;

        if (textValue.toUpperCase().indexOf(filter) > -1) {
            items[i].style.display = "";
        } else {
            items[i].style.display = "none";
        }
    }
}