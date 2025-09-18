module.exports = {
  init: $ => {
    const stage = {
      body: $("body"),
      modal: $(".modal"),
      btnVideo: $("[data-video]"),
      btn: $("[data-modal]"),
      url: "https://inscricoes.criativosdaescola.com.br/api",
    };
    if (stage.modal.length) {
      stage.btn.click(e => {
        e.stopImmediatePropagation();
        e.preventDefault();
        let id = $(e.target).data("modal");
        const scope = {
          modal: $(`.modal#${id}`),
          close: $(`.modal#${id} .btn-close`),
          form: $(`.modal#${id} form`),
          wrapper: $(`.modal#${id} .modal__wrapper`),
          message: $(`.modal#${id} .modal__message`),
          btnSubmit: $(`.modal#${id} [type="sumit"]`),
          id: $(e.target).data("code"),
          fields: {
            connect_objectives: $(`.modal#${id} .select2-connect_objectives`),
            state: $(`.modal#${id} .select2-uf`),
            city: $(`.modal#${id} .select2-city`),
          },
        };
        $.getJSON(`${stage.url}/projects/filters`, resp => {
          scope.fields.state
            .select2({
              placeholder: "",
              data: resp.states,
            })
            .change(e => {
              getCity(scope.fields.city, e);
            });

          scope.fields.connect_objectives.select2({
            placeholder: "",
            data: formatResult(resp.connect_objectives),
          });
        });

        scope.fields.city.select2({
          allowClear: true,
          placeholder: "",
        });

        stage.body.addClass("noscroll");
        scope.modal.addClass("active");

        scope.close.click(e => {
          e.preventDefault();
          stage.body.removeClass("noscroll");
          scope.modal.removeClass("active");
          scope.form[0].reset();

          scope.wrapper.removeClass("modal__wrapper--message");
        });

        scope.form.submit(e => {
          e.preventDefault();
        });

        scope.form.validate({
          rules: {
            phone: {
              minlength: 14,
            },
            mobile_phone: {
              minlength: 15,
            },
            connect_objective: {
              required: !0,
            },
            name: {
              required: !0,
            },
            state: {
              required: !0,
            },
            city: {
              required: !0,
            },
            accept: {
              required: true,
            },
            email: {
              required: !0,
              email: !0,
            },
          },
        });

        scope.btnSubmit.click(e => {
          e.preventDefault();
          e.stopImmediatePropagation();
          if (scope.form.valid()) {
            var url = `${stage.url}/projects/${scope.id}/connect`;
            $.ajax({
              type: "POST",
              url: url,
              dataType: "json",
              contentType: "application/json",
              data: JSON.stringify(payload()),
              success: function () {
                scope.wrapper.addClass("modal__wrapper--message");
              },
              error: function (data) {
                console.log(data);
                alert("Erro de sistema, por favor tente mais tarde.");
              },
            });
          }
        });

        function payload() {
          return {
            project_id: scope.id,
            name: $('[name="name"]').val(),
            email: $('[name="email"]').val(),
            city_id: $('[name="city"]').val(),
            connect_objective_id: $('[name="connect_objective"]').val(),
            school: $('[name="school"]').val(),
            phone: $('[name="phone"]').val(),
            mobile_phone: $('[name="mobile_phone"]').val(),
          };
        }
      });

      function getCity(field, e) {
        if ($(e.target).val() !== null) {
          field.select2({
            ajax: {
              url: `${stage.url}/cities?state=${$(e.target).val()}`,
              dataType: "json",
              delay: 250,
              minimumInputLength: 1,
              data: params => {
                var queryParameters = {
                  term: params.term,
                };
                return queryParameters;
              },
              processResults: (data, params) => {
                return {
                  results: filter(formatResult(data.cities), params.term),
                };
              },
              cache: true,
            },
          });
        }
      }

      function formatResult(arr) {
        let newArr = [];
        arr.map(obj => {
          newArr.push({
            id: obj.id || obj.key || obj.value || JSON.stringify(obj.values),
            text: obj.description || obj.name,
          });
        });
        return newArr;
      }

      function filter(arr, params) {
        if (params) {
          return arr.filter(obj =>
            obj.text.toLowerCase().includes(params.toLowerCase())
          );
        } else {
          return arr;
        }
      }
    }

    if (stage.btnVideo.length) {
      const scope = {
        modal: $(".modal-video"),
        close: $(`.modal-video .btn-close`),
        iframe: $(`.modal-video iframe`),
      };

      stage.btnVideo.click(e => {
        e.preventDefault();
        let link = $(e.target)
          .closest(".home__banner__item__image__video")
          .data("video");

        scope.modal.addClass("active");
        scope.iframe.attr("src", youtubeEmbed(link));

        scope.close.click(e => {
          e.preventDefault();
          stage.body.removeClass("noscroll");
          scope.modal.removeClass("active");
          scope.iframe.attr("src", "");
        });
      });
    }

    function youtubeEmbed(url) {
      var ID = "";
      url = url
        .replace(/(>|<)/gi, "")
        .split(/(vi\/|v=|\/v\/|youtu\.be\/|\/embed\/)/);
      if (url[2] !== undefined) {
        ID = url[2].split(/[^0-9a-z_\-]/i);
        ID = ID[0];
      } else {
        ID = url;
      }
      return `https://www.youtube.com/embed/${ID}`;
    }
  },
};
