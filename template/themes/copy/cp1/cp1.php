<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <div class="font-monospace text-uppercase fs-xs fg-3 d-flex align-items-center">copy</div>
                <button class="btn btn-xs btn-icon bg-transparent">
                    <i class="bi bi-copy fs-md" id="cp1" data-bs-toggle="tooltip" data-bs-title="Copy"></i>
                </button>
            </div>
        </div>
        <div class="card-body" id="cp1body">
            <!-- <h4 class="card-title">Special title treatment</h4> -->
            <?php
            $html =
                '<div class="container mt-4">
     <div class="card">
         <div class="card-header">
             <div class="d-flex justify-content-between">
                <div class="font-monospace text-uppercase fs-xs fg-3 d-flex align-items-center">copy</div>
                <button class="btn btn-xs btn-icon bg-transparent">
                    <i class="bi bi-copy fs-md" id="cp1" data-bs-toggle="tooltip" data-bs-title="Copy"></i>
                </button>
            </div>
         </div>
         <div class="card-body" id="changeAbleId">
             <!-- <h4 class="card-title">Special title treatment</h4>
                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                <a href="#" class="btn-solid theme-primary">Go somewhere</a> -->
            </div>
        </div>
 </div>
 <script>
   class cp {
    static iconBtnWithTimeOut(icon, seconds = 500) {
        const delay = Number(seconds);

        if (!Number.isInteger(delay) || delay < 500) {
            console.error("Timeout must be an integer of at least 500 milliseconds.");
            return;
        }

        const $icon = $(icon);
        //  this will update
        $icon.attr("data-bs-title", "Copied!");
        // memory leak fix: clear any existing timeout before setting a new one
        clearTimeout($icon.data("icon-reset-timeout"));
        const timeoutId = setTimeout(() => {
            // this will update
            $icon.attr("data-bs-title", "Copy");
            $icon.removeClass("bi-check-lg").addClass("bi-copy");
            //  remove the stored timeout ID from the icon element\'s data to prevent memory leaks
            $icon.removeData("icon-reset-timeout");
        }, delay);
        // data method to store the timeout ID on the icon element for future reference
        $icon.data("icon-reset-timeout", timeoutId);
    }
    static async clipBoard(output) {
        const $output = $(output);

        if ($output.length === 0) {
            console.error("Copy target not found.");
            return false;
        }

        const value = $output.is("input, textarea, select") ?
            $output.val() :
            $output.text();

        if (!value || !navigator.clipboard) {
            console.error("Failed to copy text.");
            return false;
        }

        try {
            await navigator.clipboard.writeText(value);
            return true;
        } catch (error) {
            console.error("Failed to copy text:", error);
            return false;
        }
    }
}

const pre = "#changeAbleId";

$(document)
    .off("click.cp1", "#cp1")
    .on("click.cp1", "#cp1", function () {
        const $button = $(this);
        //  this will update
        $button.removeClass("bi-copy").addClass("bi-check-lg");
        cp.clipBoard(pre);
        cp.iconBtnWithTimeOut(this, 1000);
        $button.attr("data-bs-title", "Copied!");
});
 </script>

';
            $htmlspecialchars = htmlspecialchars($html);
            echo '<pre class="language-html" id="code"><code>' . $htmlspecialchars . '</code></pre>';
            ?>
        </div>
    </div>
</div>