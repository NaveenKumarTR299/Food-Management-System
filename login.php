<script>
document.getElementById("imageInput").addEventListener("change", function(event){
    
    const file = event.target.files[0];
    const preview = document.getElementById("previewImage");
    const currentImg = document.getElementById("currentImage");

    if(file){
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";   // show preview
        currentImg.style.opacity = "0.5";  // dim old image
    } else {
        preview.style.display = "none";
        currentImg.style.opacity = "1";    // normal
    }
});
</script>
