<!-- если файл вызван напрямую, завершаем выполнение -->

<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
?>

<?
/**
 * Шаблон компонента bitrix:news.list "custom_news"
 * Выводит новости в виде карточек, как в макете build/index.html
 * Использует CSS-классы article-list, article-item и др.
 */
?>

<!-- контейнер-обёртка -->
<div class="article-list">
      <!-- цикл по всем новостям -->
     <?foreach($arResult["ITEMS"] as $arItem):?>
        <!-- кнопки «редактировать» и «удалить» для админа -->
        <?
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"));
        ?>
        
        <!-- ссылка на страницу новости. Атрибуты -->
        <a class="article-item article-list__item" 
           href="<?=$arItem["DETAIL_PAGE_URL"]?>" 
           id="<?=$this->GetEditAreaId($arItem['ID']);?>" 
           data-anim="anim-3">

            <!-- Блок с картинкой анонса -->
            <div class="article-item__background">
                <?if(is_array($arItem["PREVIEW_PICTURE"])):?>
                    <img src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" alt="<?=$arItem["NAME"]?>"/>
                <?else:?>
                    <!-- Если картинки нет, выведем заглушку, чтобы понять, что блок на месте -->
                    <div style="background: #ccc; width: 100%; height: 100px;">Нет фото</div>
                <?endif;?>
            </div>

            <!-- заголовок и текст анонса новости -->
            <div class="article-item__wrapper">
                <div class="article-item__title"><?=$arItem["NAME"]?></div>
                <div class="article-item__content">
                    <?=$arItem["PREVIEW_TEXT"]?>
                </div>
            </div>
        </a>
    <?endforeach;?>
</div>
