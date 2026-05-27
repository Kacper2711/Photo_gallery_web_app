<style>
    #galeria {
    display: flex;
    flex-wrap: wrap; 
    justify-content: center; 
    align-items: center; 
    gap: 20px; 
    margin: 20px 0; 
}

    #galeria .gallery {
        display: flex;
        flex-direction: column; 
        align-items: center; 
        width: 300px; 
    }

        #galeria .gallery img {
            max-width: 100%; 
            height: auto; 
            border: 2px solid #434343; 
            border-radius: 10px; 
        }

        #galeria .gallery .desc {
            text-align: center;
            margin-top: 10px; 
            color: #333; 
            font-size: 20px; 
        }


    .gallery:hover {
        border: 1px solid #777;
        opacity: 0.5;
    }