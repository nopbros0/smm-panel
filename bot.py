import os
from dataclasses import dataclass
from dotenv import load_dotenv
from telegram import InlineKeyboardButton, InlineKeyboardMarkup, Update
from telegram.ext import (
    Application,
    CallbackQueryHandler,
    CommandHandler,
    ContextTypes,
    MessageHandler,
    filters,
)

load_dotenv()

BOT_TOKEN = os.getenv("BOT_TOKEN", "")
ADMIN_CHAT_ID = int(os.getenv("ADMIN_CHAT_ID", "0"))


@dataclass
class Service:
    code: str
    name: str
    rate_per_1k: float


SERVICES = {
    "ig_likes": Service("ig_likes", "Instagram Likes", 1.50),
    "tt_views": Service("tt_views", "TikTok Views", 0.40),
    "yt_subs": Service("yt_subs", "YouTube Subscribers", 12.00),
}


def main_menu_keyboard() -> InlineKeyboardMarkup:
    return InlineKeyboardMarkup(
        [
            [
                InlineKeyboardButton("🛍️ Browse Services", callback_data="menu:services"),
                InlineKeyboardButton("💳 Add Funds (KHQR)", callback_data="menu:funds"),
            ],
            [
                InlineKeyboardButton("📦 My Orders", callback_data="menu:orders"),
                InlineKeyboardButton("🛟 Support", callback_data="menu:support"),
            ],
        ]
    )


async def start(update: Update, context: ContextTypes.DEFAULT_TYPE) -> None:
    context.user_data.clear()
    await update.message.reply_text(
        "សូមស្វាគមន៍មកកាន់ **SMM Panel Bot**!\nជ្រើសមុខងារខាងក្រោមដើម្បីចាប់ផ្តើម៖",
        reply_markup=main_menu_keyboard(),
        parse_mode="Markdown",
    )


async def handle_callback(update: Update, context: ContextTypes.DEFAULT_TYPE) -> None:
    query = update.callback_query
    await query.answer()
    data = query.data or ""

    if data == "menu:services":
        rows = [
            [
                InlineKeyboardButton(
                    f"{s.name} (${s.rate_per_1k}/1k)",
                    callback_data=f"svc:{key}",
                )
            ]
            for key, s in SERVICES.items()
        ]
        rows.append([InlineKeyboardButton("⬅️ Back", callback_data="menu:home")])
        await query.edit_message_text("ជ្រើសសេវាកម្ម៖", reply_markup=InlineKeyboardMarkup(rows))

    elif data.startswith("svc:"):
        key = data.split(":", 1)[1]
        service = SERVICES.get(key)
        if not service:
            return
        context.user_data["draft"] = {"service_key": key}
        context.user_data["step"] = "link"
        await query.edit_message_text(
            f"អ្នកបានជ្រើស **{service.name}**\nសូមផ្ញើ Link គោលដៅ (URL)៖",
            parse_mode="Markdown",
        )

    elif data == "menu:funds":
        await query.edit_message_text(
            "💳 **បញ្ចូលទឹកប្រាក់ (ABA QR / Bakong KHQR)**\n"
            "ផ្ទេរប្រាក់រួចផ្ញើ Screenshot វិក្កយបត្រមកកាន់ Admin ដើម្បីបញ្ជាក់។",
            reply_markup=InlineKeyboardMarkup([[InlineKeyboardButton("⬅️ Back", callback_data="menu:home")]]),
            parse_mode="Markdown",
        )

    elif data == "menu:orders":
        orders = context.user_data.get("orders", [])
        if not orders:
            text = "មិនទាន់មានការកុម្ម៉ង់នៅឡើយទេ។"
        else:
            lines = [f"#{o['id']} | {o['service']} | qty={o['qty']} | ${o['price']:.2f}" for o in orders[-5:]]
            text = "📦 **ការកុម្ម៉ង់ចុងក្រោយ៖**\n" + "\n".join(lines)
        await query.edit_message_text(
            text,
            reply_markup=InlineKeyboardMarkup([[InlineKeyboardButton("⬅️ Back", callback_data="menu:home")]]),
            parse_mode="Markdown",
        )

    elif data == "menu:support":
        await query.edit_message_text(
            "🛟 ទំនាក់ទំនងជំនួយ៖ @nopborss678797",
            reply_markup=InlineKeyboardMarkup([[InlineKeyboardButton("⬅️ Back", callback_data="menu:home")]]),
        )

    elif data == "menu:home":
        await query.edit_message_text("ម៉ឺនុយដើម៖", reply_markup=main_menu_keyboard())


async def handle_text(update: Update, context: ContextTypes.DEFAULT_TYPE) -> None:
    step = context.user_data.get("step")
    draft = context.user_data.get("draft", {})
    text = (update.message.text or "").strip()

    if step == "link":
        draft["link"] = text
        context.user_data["draft"] = draft
        context.user_data["step"] = "qty"
        await update.message.reply_text("បញ្ចូលចំនួន (Quantity, ឧទាហរណ៍ `1000`)៖", parse_mode="Markdown")
        return

    if step == "qty":
        try:
            qty = int(text)
            if qty <= 0:
                raise ValueError()
        except ValueError:
            await update.message.reply_text("សូមបញ្ចូលលេខចំនួនត្រឹមត្រូវ (ធំជាង 0)។")
            return

        service = SERVICES[draft["service_key"]]
        price = (qty / 1000) * service.rate_per_1k
        orders = context.user_data.setdefault("orders", [])
        order_id = f"SMM-{len(orders) + 1:03d}"
        order = {
            "id": order_id,
            "service": service.name,
            "link": draft["link"],
            "qty": qty,
            "price": price,
        }
        orders.append(order)
        context.user_data["step"] = None

        receipt = (
            f"✅ បានទទួលការកុម្ម៉ង់ **#{order_id}**\n"
            f"• សេវាកម្ម៖ {service.name}\n"
            f"• Link៖ {draft['link']}\n"
            f"• ចំនួន៖ {qty}\n"
            f"• តម្លៃប៉ាន់ស្មាន៖ ${price:.2f}"
        )
        await update.message.reply_text(receipt, reply_markup=main_menu_keyboard(), parse_mode="Markdown")

        if ADMIN_CHAT_ID:
            user = update.effective_user
            await context.bot.send_message(
                chat_id=ADMIN_CHAT_ID,
                text=f"🔔 Order ថ្មីពី @{user.username or user.id}\n{receipt}",
                parse_mode="Markdown",
            )


def main() -> None:
    if not BOT_TOKEN:
        raise RuntimeError("Missing BOT_TOKEN in environment.")
    app = Application.builder().token(BOT_TOKEN).build()
    app.add_handler(CommandHandler("start", start))
    app.add_handler(CallbackQueryHandler(handle_callback))
    app.add_handler(MessageHandler(filters.TEXT & ~filters.COMMAND, handle_text))
    app.run_polling()


if __name__ == "__main__":
    main()
