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


            const buttonEl = $icon;

            // Bootstrap is loaded once globally by template/_footer.php.
            const tooltip = bootstrap.Tooltip.getOrCreateInstance(buttonEl[0]);

            // 3. Change the tooltip text dynamically
            tooltip.setContent({ '.tooltip-inner': 'Copy' });
            $icon.removeClass("bi-check-lg").addClass("bi-copy");
            //  remove the stored timeout ID from the icon element's data to prevent memory leaks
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