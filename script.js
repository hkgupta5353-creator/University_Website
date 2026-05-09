let i = 0, pics = document.querySelectorAll('.img');
        setInterval(next, 3000); 
        function next() { pics[i].style.display = 'none'; i = (i + 1) % pics.length; pics[i].style.display = 'block'; }