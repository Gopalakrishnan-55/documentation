
let changes = ['head', 'master', 'footer'];

changes.forEach((change) => {
    console.log(change)
    const pre = `#${change}Body`;
    $(document).off(`click.${change}`, `#${change}`).on(`click.${change}`, `#${change}`, function () {
        const $button = $(this);
        //  this will update
        $button.removeClass("bi-copy").addClass("bi-check-lg");
        cp.clipBoard(pre);
        cp.iconBtnWithTimeOut(this, 1000);
        toolTipChangeTitle($button);
    });

})