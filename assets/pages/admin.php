<div class="wrap" id="wrap">
    <h1>Плагин  <?php echo $this->plugin_name; ?> <sup><font style="font-size: 14px;">v<?php echo $this->ver; ?></font></sup></h1>
    <div class="bvi-text-center">
        <a href="http://bvi.isvek.ru/pages/donate" target="_blank" class="bvi-link" title="Помочь проекту">Помочь проекту</a>
    </div>
    <h2 class="title">Основные настройки</h2>
    <p>Настройки панели слабовидящих</p>
    <form id="bvi_settings_save">
        <table class="form-table">
            <tbody>
            <tr>
                <th scope="row">
                    <label for="BviPanel">Включить плагин?</label>
                </th>
                <td>
                    <select name="BviPanel" id="BviPanel" class="postform">
                        <option class="level-0" value="1" <?php selected( $this->get_option['BviPanel'], '1' ); ?>>Включить</option>
                        <option class="level-0" value="0" <?php selected( $this->get_option['BviPanel'], '0' ); ?>>Выключить</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelBg">Цвета сайта:</label>
                </th>
                <td>
                    <select name="BviPanelBg" id="BviPanelBg" class="postform">
                        <option class="level-0" value="white" <?php selected( $this->get_option['BviPanelBg'], 'white' ); ?>>Белым по черному</option>
                        <option class="level-0" value="black" <?php selected( $this->get_option['BviPanelBg'], 'black' ); ?>>Черным по белому</option>
                        <option class="level-0" value="blue"  <?php selected( $this->get_option['BviPanelBg'], 'blue' ); ?>>Темно-синим по голубому</option>
                        <option class="level-0" value="brown" <?php selected( $this->get_option['BviPanelBg'], 'brown' ); ?>>Коричневым по бежевому</option>
                        <option class="level-0" value="green" <?php selected( $this->get_option['BviPanelBg'], 'green' ); ?>>Зеленым по темно-коричневому</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelFontSize">Размер шрифта</label>
                </th>
                <td>
                    <select name="BviPanelFontSize" id="BviPanelFontSize" class="postform">
                        <option class="level-0" value="14" <?php selected( $this->get_option['BviPanelFontSize'], '14' ); ?>>14 px</option>
                        <option class="level-0" value="16" <?php selected( $this->get_option['BviPanelFontSize'], '16' ); ?>>16 px</option>
                        <option class="level-0" value="18" <?php selected( $this->get_option['BviPanelFontSize'], '18' ); ?>>18 px</option>
                        <option class="level-0" value="20" <?php selected( $this->get_option['BviPanelFontSize'], '20' ); ?>>20 px</option>
                        <option class="level-0" value="23" <?php selected( $this->get_option['BviPanelFontSize'], '23' ); ?>>23 px</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelLetterSpacing">Интервал между буквами</label>
                </th>
                <td>
                    <select name="BviPanelLetterSpacing" id="BviPanelLetterSpacing" class="postform">
                        <option class="level-0" value="normal"  <?php selected( $this->get_option['BviPanelLetterSpacing'], 'normal' ); ?>>Стандартный</option>
                        <option class="level-0" value="average" <?php selected( $this->get_option['BviPanelLetterSpacing'], 'average' ); ?>>Средний</option>
                        <option class="level-0" value="big"     <?php selected( $this->get_option['BviPanelLetterSpacing'], 'big' ); ?>>Большой</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelLineHeight">Интервал между строками</label>
                </th>
                <td>
                    <select name="BviPanelLineHeight" id="BviPanelLineHeight" class="postform">
                        <option class="level-0" value="normal"  <?php selected( $this->get_option['BviPanelLineHeight'], 'normal' ); ?>>Стандартный</option>
                        <option class="level-0" value="average" <?php selected( $this->get_option['BviPanelLineHeight'], 'average' ); ?>>Средний</option>
                        <option class="level-0" value="big"     <?php selected( $this->get_option['BviPanelLineHeight'], 'big' ); ?>>Большой</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelImg">Изображения</label>
                </th>
                <td>
                    <select name="BviPanelImg" id="BviPanelImg" class="postform">
                        <option class="level-0" value="grayScale"  <?php selected( $this->get_option['BviPanelImg'], 'grayScale' ); ?>>Черно-белые</option>
                        <option class="level-0" value="1"  <?php selected( $this->get_option['BviPanelImg'], '1' ); ?>>Включить</option>
                        <option class="level-0" value="0" <?php selected( $this->get_option['BviPanelImg'], '0' ); ?>>Выключить</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelImgXY">Сохранение размера исходного изображения</label>
                </th>
                <td>
                    <select name="BviPanelImgXY" id="BviPanelImgXY" class="postform">
                        <option class="level-0" value="1"  <?php selected( $this->get_option['BviPanelImgXY'], '1' ); ?>>Включить</option>
                        <option class="level-0" value="0" <?php selected( $this->get_option['BviPanelImgXY'], '0' ); ?>>Выключить</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelReload">Перезагрузка страницы</label>
                </th>
                <td>
                    <select name="BviPanelReload" id="BviPanelReload" class="postform">
                        <option class="level-0" value="1"  <?php selected( $this->get_option['BviPanelReload'], '1' ); ?>>Включить</option>
                        <option class="level-0" value="0" <?php selected( $this->get_option['BviPanelReload'], '0' ); ?>>Выключить</option>
                    </select>
                </td>
            </tr>
            <tr>
            <tr>
                <th scope="row">
                    <label for="BviPlay">Синтез речи</label>
                </th>
                <td>
                    <select name="BviPlay" id="BviPlay" class="postform">
                        <option class="level-0" value="1"  <?php selected( $this->get_option['BviPlay'], '1' ); ?>>Включить</option>
                        <option class="level-0" value="0" <?php selected( $this->get_option['BviPlay'], '0' ); ?>>Выключить</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviFixPanel">Зафиксировать панель настроек вверху страницы</label>
                </th>
                <td>
                    <input id="BviFixPanel" name="BviFixPanel" type="checkbox" value="<?php echo $this->get_option['BviFixPanel'];?>"  <?php checked( $this->get_option['BviFixPanel'], 1); ?>>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviCloseClassAndId">Отключить class & id</label>
                </th>
                <td>
                    <input id="BviCloseClassAndId" type="text" name="BviCloseClassAndId" value="<?php echo $this->get_option['BviCloseClassAndId']?>" class="regular-text code">
                    <p>Впишите название <u>class</u> или <u>id</u> через запятую для отключеня при включении версии для слабовидящих.
                        <br>
                        Например: <code>.className1,.className2,#idName1</code>
                        <br>
                        Правильно вводите название класса или ид иначе плагин не будет работать.</p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelText">Название сыллки</label>
                </th>
                <td>
                    <input id="BviPanelText" type="text" name="BviPanelText" value="<?php echo $this->get_option['BviPanelText'];?>" class="regular-text code">
                    <p>Название сыллки включения плагина виджет</p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelCloseText">Название сыллки</label>
                </th>
                <td>
                    <input id="BviPanelCloseText" type="text" name="BviPanelCloseText" value="<?php echo $this->get_option['BviPanelCloseText'];?>" class="regular-text code">
                    <p>Название сыллки выключения плагина</p>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviTextBg">Фон кнопки</label>
                </th>
                <td>
                    <input id="BviTextBg" type="text" name="BviTextBg" value="<?php echo $this->get_option['BviTextBg'];?>" class="bvi-color-picker-BviTextBg" />
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviTextColor">Цвет текста кнопки и иконки</label>
                </th>
                <td>
                    <input id="BviTextColor" type="text" name="BviTextColor" value="<?php echo $this->get_option['BviTextColor'];?>" class="bvi-color-picker-BviTextColor" />
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviSizeIcon">Размер иконки</label>
                </th>
                <td>
                    <select name="BviSizeIcon" id="BviSizeIcon" class="postform">
                        <option class="level-0" value="18" <?php selected( $this->get_option['BviSizeIcon'], '18' ); ?>>18px</option>
                        <option class="level-0" value="20" <?php selected( $this->get_option['BviSizeIcon'], '20' ); ?>>20px</option>
                        <option class="level-0" value="22" <?php selected( $this->get_option['BviSizeIcon'], '22' ); ?>>22px</option>
                        <option class="level-0" value="24" <?php selected( $this->get_option['BviSizeIcon'], '24' ); ?>>24px</option>
                        <option class="level-0" value="26" <?php selected( $this->get_option['BviSizeIcon'], '26' ); ?>>26px</option>
                        <option class="level-0" value="28" <?php selected( $this->get_option['BviSizeIcon'], '28' ); ?>>28px</option>
                        <option class="level-0" value="30" <?php selected( $this->get_option['BviSizeIcon'], '30' ); ?>>30px</option>
                        <option class="level-0" value="32" <?php selected( $this->get_option['BviSizeIcon'], '32' ); ?>>32px</option>
                        <option class="level-0" value="34" <?php selected( $this->get_option['BviSizeIcon'], '34' ); ?>>34px</option>
                        <option class="level-0" value="36" <?php selected( $this->get_option['BviSizeIcon'], '36' ); ?>>36px</option>
                        <option class="level-0" value="38" <?php selected( $this->get_option['BviSizeIcon'], '38' ); ?>>38px</option>
                        <option class="level-0" value="40" <?php selected( $this->get_option['BviSizeIcon'], '40' ); ?>>40px</option>
                        <option class="level-0" value="42" <?php selected( $this->get_option['BviSizeIcon'], '42' ); ?>>42px</option>
                        <option class="level-0" value="44" <?php selected( $this->get_option['BviSizeIcon'], '44' ); ?>>44px</option>
                        <option class="level-0" value="46" <?php selected( $this->get_option['BviSizeIcon'], '46' ); ?>>46px</option>
                        <option class="level-0" value="48" <?php selected( $this->get_option['BviSizeIcon'], '48' ); ?>>48px</option>
                        <option class="level-0" value="50" <?php selected( $this->get_option['BviSizeIcon'], '50' ); ?>>50px</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviSizeText">Размер шрифта кнопки</label>
                </th>
                <td>
                    <select name="BviSizeText" id="BviSizeText" class="postform">
                        <option class="level-0" value="12" <?php selected( $this->get_option['BviSizeText'], '12' ); ?>>12px</option>
                        <option class="level-0" value="13" <?php selected( $this->get_option['BviSizeText'], '13' ); ?>>13px</option>
                        <option class="level-0" value="14" <?php selected( $this->get_option['BviSizeText'], '14' ); ?>>14px</option>
                        <option class="level-0" value="15" <?php selected( $this->get_option['BviSizeText'], '15' ); ?>>15px</option>
                        <option class="level-0" value="16" <?php selected( $this->get_option['BviSizeText'], '16' ); ?>>16px</option>
                        <option class="level-0" value="17" <?php selected( $this->get_option['BviSizeText'], '17' ); ?>>17px</option>
                        <option class="level-0" value="18" <?php selected( $this->get_option['BviSizeText'], '18' ); ?>>18px</option>
                        <option class="level-0" value="19" <?php selected( $this->get_option['BviSizeText'], '19' ); ?>>19px</option>
                        <option class="level-0" value="20" <?php selected( $this->get_option['BviSizeText'], '20' ); ?>>20px</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="BviPanelNoWork"><u>Включите</u> если плагин не работает</label>
                </th>
                <td>
                    <select name="BviPanelNoWork" id="BviPanelNoWork" class="postform">
                        <option class="level-0" value="1"  <?php selected( $this->get_option['BviPanelNoWork'], '1' ); ?>>Включить</option>
                        <option class="level-0" value="0" <?php selected( $this->get_option['BviPanelNoWork'], '0' ); ?>>Выключить</option>
                    </select>
                </td>
            </tr>
            </tbody>
        </table>
        <p class="submit">
            <?php wp_nonce_field( 'settings_save','settings_save'); ?>
            <input type="hidden" name="action" value="settings_save">
            <input type="submit" name="submit" id="submit" class="button button-primary" value="Сохранить настройки">
        </p>
    </form>
    <form id="bvi_settings_reset">
        <?php wp_nonce_field( 'settings_reset','settings_reset'); ?>
        <input type="hidden" name="action" value="settings_reset">
        <input type="submit" name="submit" id="submit" class="button button-primary" value="Сбросить настройки">
    </form>
</div>