<nav>
    <nav>


        <ul>
            <li>
                <a href='/photo/new'>Add Photo</a>
    
            </li>
    
            <li>
                <a href='/gallery'>Gallery</a>
                
            </li>
            <?php
            if (!(isset($model->user_id))){
            echo "<li><a  href='/login/new'>Log in</a></li>";
            echo "<li><a  href='/register/new'>Register</a></li>";
            }
            else
           echo "<li><a  href='/logout'>Log out</a></li>";
            ?>
    
        </ul>
    </nav>
</nav>