$(() => {
    const text = "Люблю путешествовать!"
    let i = 0;
    let elem = $(".text-main")

    function tecd() {
        if (i < text.length) {
            elem.html(`${elem.html()}${text.charAt(i)}`)
            i++;
            setTimeout(tecd, 150)
        } else {
            setTimeout(() => {
                i = 0;
                elem.html("")
                tecd();
            })
        }
    }; tecd()
})