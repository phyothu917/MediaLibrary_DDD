<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<style>
    /* Premium Minimal Form Scaffolding Layout */
    .suggest-page-wrap {
        max-width: 650px;
        margin: 2.5rem auto 4.5rem auto;
        padding: 0 1.5rem;
    }

    .suggest-page-wrap h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.02em;
        margin: 0 0 1.5rem 0;
        line-height: 1.2;
    }

    .suggest-page-wrap p {
        font-size: 1.05rem;
        color: #727c7a;
        margin: 0 0 0.5rem 0;
        line-height: 1.6;
    }

    .suggest-page-wrap p.message {
        color: var(--original-red);
        background: rgba(255, 0, 0, 0.05);
        padding: 1rem;
        border-radius: 4px;
        font-weight: 600;
        margin-bottom: 2rem;
    }

    /* Clean Input Rows */
    .suggest-form {
        margin-top: 2.5rem;
    }

    .form-group {
        margin-bottom: 1.75rem;
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #727c7a;
        margin-bottom: 0.6rem;
    }

    /* Standardized Input Styling Boxes */
    .suggest-form input[type="text"],
    .suggest-form select,
    .suggest-form textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 0.85rem 1rem;
        font-size: 0.95rem;
        color: var(--text-dark);
        background-color: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 4px;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .suggest-form input[type="text"]:focus,
    .suggest-form select:focus,
    .suggest-form textarea:focus {
        border-color: #54A498;
        box-shadow: 0 0 0 3px rgba(84, 164, 152, 0.1);
    }

    .suggest-form textarea {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
    }

    /* Styled Select Boxes Layout */
    .suggest-form select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23727c7a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1em;
        padding-right: 2.5rem;
    }

    /* Custom Text Underline Clean Anchor Styles */
    .suggest-page-wrap a {
        color: #54A498;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.15s ease;
    }

    .suggest-page-wrap a:hover {
        text-decoration: underline;
        text-underline-offset: 4px;
        text-decoration-thickness: 1px;
    }

    /* System Form Action Submission Button */
    .suggest-form .btn {
        background-color: #54A498;
        color: #ffffff;
        border: none;
        padding: 0.95rem 2rem;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-radius: 4px;
        cursor: pointer;
        width: 100%;
        transition: opacity 0.2s ease;
        margin-top: 0.5rem;
    }

    .suggest-form .btn:hover {
        opacity: 0.92;
    }
</style>

<div class="section page">
    <div class="suggest-page-wrap">

        <h1>Suggest a Media Item</h1>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'thanks') {
            echo '<p>Thanks for the email! I&rsquo;ll check out your suggestion shortly!</p>';
        } else {
            if (isset($error_message)) {
                echo '<p class="message">' .
                    htmlspecialchars($error_message) .
                    '</p>';
            } else {
                echo '
                    <p>If you think there is something I&rsquo;m missing, let me know!</p>
                    <p>Complete the form to send an email.</p>
                ';
            } ?>
            <form method="post" class="suggest-form" action="">

                <div class="form-group">
                    <label for="name">Name (required)</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php if (isset($name)) {
                            echo htmlspecialchars($name);
                        } ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email (required)</label>
                    <input
                        type="text"
                        id="email"
                        name="email"
                        value="<?php if (isset($email)) {
                            echo htmlspecialchars($email);
                        } ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="category">Category (required)</label>
                    <select id="category" name="category">
                        <option value="" disabled selected>Select One</option>

                        <?php foreach ($categories as $cat) {
                            echo "<option value=\"" .
                                htmlspecialchars($cat) .
                                "\"";

                            if (isset($category) && $category === $cat) {
                                echo ' selected';
                            }

                            echo '>' . htmlspecialchars($cat) . '</option>';
                        } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Title (required)</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?php if (isset($title)) {
                            echo htmlspecialchars($title);
                        } ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="format">Format</label>
                    <select id="format" name="format">
                        <option value="" disabled selected>Select One</option>

                        <?php foreach ($formats as $cat_key => $optgroups) {
                            echo "<optgroup label=\"" .
                                htmlspecialchars($cat_key) .
                                "\">";

                            foreach ($optgroups as $optgroup) {
                                echo "<option value=\"" .
                                    htmlspecialchars($optgroup) .
                                    "\"";

                                if (isset($format) && $format == $optgroup) {
                                    echo ' selected';
                                }

                                echo '>' .
                                    htmlspecialchars($optgroup) .
                                    '</option>';
                            }

                            echo '</optgroup>';
                        } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select id="genre" name="genre">
                        <option value="" disabled selected>Select One</option>

                        <?php foreach ($genres as $cat_key => $options) {
                            echo "<optgroup label=\"" .
                                htmlspecialchars($cat_key) .
                                "\">";

                            foreach ($options as $option) {
                                echo "<option value=\"" .
                                    htmlspecialchars($option) .
                                    "\"";

                                if (isset($genre) && $genre == $option) {
                                    echo ' selected';
                                }

                                echo '>' .
                                    htmlspecialchars($option) .
                                    '</option>';
                            }

                            echo '</optgroup>';
                        } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="year">Year</label>
                    <input
                        type="text"
                        id="year"
                        name="year"
                        value="<?php if (isset($year)) {
                            echo htmlspecialchars($year);
                        } ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="details">Additional Details</label>
                    <textarea name="details" id="details"><?php if (
                        isset($details)
                    ) {
                        echo htmlspecialchars($_POST['details']);
                    } ?></textarea>
                </div>

                <!-- Honey-pot field hidden securely from users -->
                <div class="form-group" style="display:none">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address">
                    <p>Please leave this field blank</p>
                </div>
                
                <input type="submit" value="Send" class="btn">

            </form>
        <?php
        } ?>

    </div>
</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>
