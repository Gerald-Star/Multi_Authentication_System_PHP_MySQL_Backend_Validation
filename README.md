# DIFFERENCES


<div class="col-sm-4"><strong>First Name:</strong></div>

        <div><?php echo htmlspecialchars($_SESSION['first_name']); ?></div>

        and 

        <div class="col-sm-8"> <?= $_SESSION["first_name"] ?></div>


        When to use $_SESSION and what it is




           <!---<input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>">---->





            <input type="email" class="form-control" id="email" name="email"
            value="<?= htmlspecialchars($email ?? '') ?>">