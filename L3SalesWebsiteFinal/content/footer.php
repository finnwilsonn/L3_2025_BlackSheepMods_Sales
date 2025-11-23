</div> <!-- end of container -->
<script src="index.js"></script>

 <!-- Add jquery to bottom of pages -->
<script>
	$('.dropbtn').click(function()
		{
			$('.dropdown').toggleClass('display');
		}
	)

	// Make navigation button clickable

	$('.fa-bars').click(function()
	{
		$('.menu-content').toggle();	
	})

</script>
	
<!-- Lightbox Javascript... -->
<script src="../js/simple-lightbox.min.js"></script>
	
<script>
	(function() {
		var $gallery = new SimpleLightbox('.gallery a', {});
	})();
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const dropdownBtns = document.querySelectorAll(".dropdown-btn");

    dropdownBtns.forEach(btn => {
        btn.addEventListener("click", function() {
            this.classList.toggle("active");
            const dropdown = this.nextElementSibling;
            if (dropdown.style.display === "flex") {
                dropdown.style.display = "none";
            } else {
                dropdown.style.display = "flex";
            }
        });
    });
});
</script>

<script src="../js/index.js"></script>

</body>

</html>
