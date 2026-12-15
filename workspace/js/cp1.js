
function setupCopyButton(name, target) {
    $(document)
        .off(`click.${name}`, `#${name}`)
        .on(`click.${name}`, `#${name}`, function (event) {
            event.preventDefault();

            const $button = $(this);
            $button.removeClass("bi-copy").addClass("bi-check-lg");

            try {
                toolTipChangeTitle($button);
            } catch (error) {
                console.warn("Could not update the copy tooltip", error);
            }

            cp.clipBoard(target);
            cp.iconBtnWithTimeOut(this, 1000);
        });
}

setupCopyButton("cp1", "#cp1body");
setupCopyButton("cp2", "#cp2body");


function toolTipChangeTitle($id, title = 'Copied!') {
    // Bootstrap is loaded once globally by template/_footer.php.
    const tooltip = bootstrap.Tooltip.getOrCreateInstance($id[0]);
    // 3. Change the tooltip text dynamically
    tooltip.setContent({ '.tooltip-inner': title });
}
