    <?php
    include './inc/Header.php';
    ?>

    <!-- Main Start -->
    <main>

        <div class="col-lg-6 m-auto mt-5">
            <div class="card">
                <div class="card-header">Add Todo</div>
                <div class="card-body">
                    <form action="./controller/StoreTodo.php" method="POST">
                        <input
                            name="title"
                            type="text"
                            class="form-control mb-2 <?= isset($_SESSION['title_error']) ? 'is-invalid' : '' ?>"
                            placeholder="Todo Title">

                        <?php if (isset($_SESSION['title_error'])): ?>

                            <span class="text-danger">
                                <?= $_SESSION['title_error']; ?>
                            </span>

                        <?php
                            unset($_SESSION['title_error']);
                        endif;
                        ?>
    

                        <input name="date" type="date" class="form-control mb-3">
                        <textarea name="details" id="" class="form-control mb-3" placeholder="Write Your Todo Note Here..."></textarea>
                        <button type="submit" class="btn btn-dark w-100">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <!-- Main End -->



    <?php
    include './inc/Footer.php';
    session_unset();
    ?>