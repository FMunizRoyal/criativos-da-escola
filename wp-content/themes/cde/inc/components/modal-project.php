<section class="modal" id="connect">
  <div class="modal__wrapper">
    <div class="modal__header hide-desk">
      <img src="<?= get_template_directory_uri(); ?>/assets/img/elements/modal/icon-chat.svg" alt="">
      <a href="" class="btn-close">
        <img src="<?= get_template_directory_uri(); ?>/assets/img/elements/modal/icon-close.svg" alt="">
      </a>
    </div>

    <div class="modal__message">
      <h2>Sua mensagem foi enviada com sucesso!</h2>
      <p>Essa é uma ferramenta que faz uma ponte entre você (que nos autorizou a passar os contatos para o grupo) e as(os) estudantes que estão transformando suas realidades!
<br><br><span>Ficamos muito felizes com essa conexão e esperamos que o grupo possa retornar seu contato para que outras histórias de mudança possam ocorrer por todo o país!!</span></p>
      <button class="btn btn--primary btn-close">Fechar</button>
    </div>
    <div class="modal__text">
      <h2>Conecte-se com o grupo!</h2>
      <h4>Juntas e juntos podemos ampliar a transformação que já está sendo realizada por estudantes de todo o país!</h4>
      <p>Preencha as informações abaixo e permita que o grupo possa entrar em contato com você! Caso o grupo tenha interesse, <strong>vai ter acesso a seu contato para que vocês possam dialogar.</strong></p>
    </div>
    <form class="modal__form">
      <div class="modal__form__wrapper">
        <label>
          <p>Eu Gostaria de:</p>
          <label class="dropdown">
            <select name="connect_objective" class="select2-connect_objectives" required>
              <option value="" selected class="placeholdered"></option>
            </select>
          </label>
        </label>
        <label>
          <p>Nome Completo</p>
          <input type="text" name="name" required>
        </label>
        <label>
          <p>E-mail</p>
          <input type="text" name="email" required>
        </label>
        <label>
          <p>Celular (opcional)</p>
          <input type="text" name="mobile_phone" class="mobile_phone">
        </label>
        <label>
          <p>Telefone (opcional)</p>
          <input type="text" name="phone" class="phone">
        </label>
        <label>
          <p>Estado</p>
          <label class="dropdown">
            <select name="state" class="select2-uf" required>
              <option value="" selected class="placeholdered"></option>
            </select>
          </label>
        </label>
        <label>
          <p>Cidade</p>
          <label class="dropdown">
            <select name="city" class="select2-city" required>
              <option value="" selected class="placeholdered"></option>
            </select>
          </label>
        </label>
        <label>
          <p>Escola/ Organização (opcional)</p>
          <input type="text" name="school">
        </label>
          <label class="checkbox">
            <input type="checkbox" name="accept" >
            <span></span>
            <p>Autorizo o envio de minhas informações para a pessoa responsável pela inscrição do projeto e compreendo que o Criativos não possui responsabilidade no diálogo ou em quaisquer trocas que possam ocorrer a partir desse contato.</p>
          </label>
      </div>
      <div class="modal__form__buttons">
        <button class="btn btn-close">Voltar</button>
        <button type="sumit" class="btn btn--primary">Enviar</button>
      </div>

    </form>

  </div>
</section>