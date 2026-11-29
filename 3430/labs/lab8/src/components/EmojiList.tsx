
import { useState } from "react";
import "../styles/EmojiList.css";
import { getRandomEmoji, type Emoji } from "./getEmoji";

type EmojiListProps = {
    lightsOn: boolean;
};

export default function EmojiList({ lightsOn }: EmojiListProps) {
    const [emojis, setEmojis] = useState<Emoji[]>([getRandomEmoji()]);

    function addEmoji() {
        setEmojis(oldEmojis => [...oldEmojis, getRandomEmoji()]);
    }

    return (
        <section className="EmojiList">
            <h2>Emoji Collection</h2>

            <ul>
                {emojis.map(emoji => (
                    <li
                        className="emoji"
                        key={emoji.id}
                        style={{
                            boxShadow: lightsOn
                                ? "none"
                                : "0 0 .3em .1em lime"
                        }}
                    >
                        {emoji.emoji}
                    </li>
                ))}
            </ul>

            <button type="button" onClick={addEmoji}>
                Add Emoji
            </button>
        </section>
    );
}
