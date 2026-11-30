<?php

namespace TelegramBot\Api\Test\Types;

use PHPUnit\Framework\TestCase;
use TelegramBot\Api\Types\Message;
use TelegramBot\Api\Types\Rich\RichBlock;
use TelegramBot\Api\Types\Rich\RichBlockButtons;
use TelegramBot\Api\Types\Rich\RichBlockDocument;
use TelegramBot\Api\Types\Rich\RichBlockExpandableBlockQuotation;
use TelegramBot\Api\Types\Rich\RichBlockList;
use TelegramBot\Api\Types\Rich\RichBlockParagraph;
use TelegramBot\Api\Types\Rich\RichBlockPhoto;
use TelegramBot\Api\Types\Rich\RichBlockSectionHeading;
use TelegramBot\Api\Types\Rich\RichBlockTable;
use TelegramBot\Api\Types\Rich\RichMessage;
use TelegramBot\Api\Types\Rich\RichText;
use TelegramBot\Api\Types\Rich\RichTextBold;
use TelegramBot\Api\Types\Rich\RichTextCustomEmoji;
use TelegramBot\Api\Types\Rich\RichTextDateTime;
use TelegramBot\Api\Types\Rich\RichTextTextMention;
use TelegramBot\Api\Types\Rich\RichTextUrl;
use TelegramBot\Api\Types\Update;

class RichMessageTest extends TestCase
{
    public function testMessageCarriesRichMessage()
    {
        $message = Message::fromResponse([
            'message_id' => 7,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'private'],
            'rich_message' => [
                'is_rtl' => true,
                'blocks' => [
                    ['type' => 'heading', 'text' => 'Title', 'size' => 2],
                ],
            ],
        ]);

        $richMessage = $message->getRichMessage();

        $this->assertInstanceOf(RichMessage::class, $richMessage);
        $this->assertTrue($richMessage->getIsRtl());
        $this->assertCount(1, $richMessage->getBlocks());

        $heading = $richMessage->getBlocks()[0];
        $this->assertInstanceOf(RichBlockSectionHeading::class, $heading);
        $this->assertSame('heading', $heading->getType());
        $this->assertSame('Title', $heading->getText());
        $this->assertSame(2, $heading->getSize());
    }

    public function testRichTextIsPlainStringArrayOrEntity()
    {
        $this->assertSame('plain', RichText::fromResponse('plain'));

        $mixed = RichText::fromResponse([
            'Bot API ',
            ['type' => 'bold', 'text' => '10.3'],
            ['type' => 'url', 'text' => 'docs', 'url' => 'https://core.telegram.org'],
        ]);

        $this->assertIsArray($mixed);
        $this->assertSame('Bot API ', $mixed[0]);
        $this->assertInstanceOf(RichTextBold::class, $mixed[1]);
        $this->assertSame('10.3', $mixed[1]->getText());
        $this->assertInstanceOf(RichTextUrl::class, $mixed[2]);
        $this->assertSame('https://core.telegram.org', $mixed[2]->getUrl());
    }

    public function testNestedRichTextEntities()
    {
        $bold = RichText::fromResponse([
            'type' => 'bold',
            'text' => ['very ', ['type' => 'italic', 'text' => 'nested']],
        ]);

        $this->assertInstanceOf(RichTextBold::class, $bold);
        $this->assertSame('very ', $bold->getText()[0]);
        $this->assertSame('nested', $bold->getText()[1]->getText());
    }

    public function testRichTextEntitiesWithoutText()
    {
        $emoji = RichText::fromResponse([
            'type' => 'custom_emoji',
            'custom_emoji_id' => '5368324170671202286',
            'alternative_text' => '👍',
        ]);
        $this->assertInstanceOf(RichTextCustomEmoji::class, $emoji);
        $this->assertSame('5368324170671202286', $emoji->getCustomEmojiId());
        $this->assertSame('👍', $emoji->getAlternativeText());

        $dateTime = RichText::fromResponse([
            'type' => 'date_time',
            'text' => 'tomorrow',
            'unix_time' => 1700000000,
            'date_time_format' => 'EEEE',
        ]);
        $this->assertInstanceOf(RichTextDateTime::class, $dateTime);
        $this->assertSame(1700000000, $dateTime->getUnixTime());
        $this->assertSame('EEEE', $dateTime->getDateTimeFormat());

        $mention = RichText::fromResponse([
            'type' => 'text_mention',
            'text' => 'Alice',
            'user' => ['id' => 3, 'is_bot' => false, 'first_name' => 'Alice'],
        ]);
        $this->assertInstanceOf(RichTextTextMention::class, $mention);
        $this->assertSame(3, $mention->getUser()->getId());
    }

    public function testEveryBlockTypeIsDecoded()
    {
        $blocks = RichMessage::fromResponse(['blocks' => [
            ['type' => 'paragraph', 'text' => 'p'],
            ['type' => 'list', 'items' => [[
                'label' => '1.',
                'blocks' => [['type' => 'paragraph', 'text' => 'item']],
                'has_checkbox' => true,
                'is_checked' => true,
                'value' => 1,
                'type' => '1',
            ]]],
            ['type' => 'table', 'is_compact' => true, 'is_bordered' => true, 'cells' => [
                [['text' => 'A', 'is_header' => true, 'colspan' => 2, 'align' => 'center']],
                [['text' => '1']],
            ]],
            ['type' => 'photo', 'has_spoiler' => true, 'photo' => [
                ['file_id' => 'f', 'file_unique_id' => 'u', 'width' => 10, 'height' => 20],
            ], 'caption' => ['text' => 'cap', 'credit' => 'me']],
            ['type' => 'buttons', 'align' => 'left', 'buttons' => [
                ['text' => 'Open', 'url' => 'https://t.me', 'style' => 'link'],
                ['text' => 'Off', 'disabled' => []],
            ]],
            ['type' => 'expandable_blockquote', 'text' => 'hidden', 'credit' => 'nobody'],
            ['type' => 'document', 'document' => ['file_id' => 'd', 'file_unique_id' => 'du']],
        ]])->getBlocks();

        $this->assertInstanceOf(RichBlockParagraph::class, $blocks[0]);

        $this->assertInstanceOf(RichBlockList::class, $blocks[1]);
        $item = $blocks[1]->getItems()[0];
        $this->assertSame('1.', $item->getLabel());
        $this->assertTrue($item->getHasCheckbox());
        $this->assertTrue($item->getIsChecked());
        $this->assertSame(1, $item->getValue());
        $this->assertSame('1', $item->getType());
        $this->assertInstanceOf(RichBlockParagraph::class, $item->getBlocks()[0]);

        $this->assertInstanceOf(RichBlockTable::class, $blocks[2]);
        $this->assertTrue($blocks[2]->getIsCompact());
        $this->assertTrue($blocks[2]->getIsBordered());
        $cell = $blocks[2]->getCells()[0][0];
        $this->assertSame('A', $cell->getText());
        $this->assertTrue($cell->getIsHeader());
        $this->assertSame(2, $cell->getColspan());
        $this->assertSame('center', $cell->getAlign());

        $this->assertInstanceOf(RichBlockPhoto::class, $blocks[3]);
        $this->assertTrue($blocks[3]->getHasSpoiler());
        $this->assertSame('f', $blocks[3]->getPhoto()[0]->getFileId());
        $this->assertSame('cap', $blocks[3]->getCaption()->getText());
        $this->assertSame('me', $blocks[3]->getCaption()->getCredit());

        $this->assertInstanceOf(RichBlockButtons::class, $blocks[4]);
        $this->assertSame('left', $blocks[4]->getAlign());
        $this->assertSame('link', $blocks[4]->getButtons()[0]->getStyle());
        $this->assertNotNull($blocks[4]->getButtons()[1]->getDisabled());

        $this->assertInstanceOf(RichBlockExpandableBlockQuotation::class, $blocks[5]);
        $this->assertSame('nobody', $blocks[5]->getCredit());

        $this->assertInstanceOf(RichBlockDocument::class, $blocks[6]);
        $this->assertSame('d', $blocks[6]->getDocument()->getFileId());
    }

    public function testUnknownBlockAndTextTypesDoNotBreakDecoding()
    {
        $block = RichBlock::fromResponse(['type' => 'block_from_the_future']);
        $this->assertSame(RichBlock::class, get_class($block));
        $this->assertSame('block_from_the_future', $block->getType());

        $text = RichText::fromResponse(['type' => 'text_from_the_future', 'text' => 'x']);
        $this->assertSame(RichText::class, get_class($text));
        $this->assertSame('text_from_the_future', $text->getType());
    }

    public function testCommunityChatJoined()
    {
        $message = Message::fromResponse([
            'message_id' => 7,
            'date' => 1700000000,
            'chat' => ['id' => 1, 'type' => 'supergroup'],
            'community_chat_joined' => ['community' => ['id' => 5, 'name' => 'Devs']],
        ]);

        $this->assertSame(5, $message->getCommunityChatJoined()->getCommunity()->getId());
        $this->assertSame('Devs', $message->getCommunityChatJoined()->getCommunity()->getName());
    }

    public function testStoppedMessageGenerationUpdate()
    {
        $update = Update::fromResponse([
            'update_id' => 1,
            'stopped_message_generation' => [
                'chat' => ['id' => 3, 'type' => 'private'],
                'message_thread_id' => 4,
                'draft_id' => 99,
            ],
        ]);

        $stopped = $update->getStoppedMessageGeneration();

        $this->assertSame(3, $stopped->getChat()->getId());
        $this->assertSame(4, $stopped->getMessageThreadId());
        $this->assertSame(99, $stopped->getDraftId());
    }
}
