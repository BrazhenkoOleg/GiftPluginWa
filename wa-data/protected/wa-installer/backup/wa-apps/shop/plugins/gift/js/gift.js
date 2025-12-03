$(function () {

    $("#gift-btn").on("click", function () {
        $.post("?plugin=gift&module=api", { action: "get_gift" }, function (res) {
            if (res.error) { alert(res.error); return; }
            $("#gift-image").attr("src", res.image);
            $("#gift-name").text(res.name);
            $("#gift-price").text(res.price);
            $("#gift-url").attr("href", res.url);
            $("#gift-result").show();
        }, "json");
    });

    $("#gift-email-form").on("submit", function (e) {
        e.preventDefault();
        var email = $(this).find("input[name=email]").val();
        $.post("?plugin=gift&module=api", {
            action: "send_email",
            email: email,
            product: {
                name: $("#gift-name").text(),
                price: $("#gift-price").text(),
                url: $("#gift-url").attr("href")
            }
        }, function (res) {
            if (res.error) { alert(res.error); return; }
            $("#gift-email-success").show();
        }, "json");
    });

});
