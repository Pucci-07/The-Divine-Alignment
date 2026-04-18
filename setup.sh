#!/bin/bash

USERS_FILE="/var/www/html/users.txt"
PASSWORDS_FILE="/var/www/html/passwords.txt"
TARGET_LINE=75

> "$USERS_FILE"
> "$PASSWORDS_FILE"

# Listes de bases pour générer des noms/mots de passe réalistes
FIRST_NAMES=("alice" "bob" "charlie" "diana" "eve" "frank" "grace" "hank" "iris" "jack"
             "karen" "leo" "mona" "nate" "olivia" "peter" "quinn" "rachel" "steve" "tina"
             "ursula" "victor" "wendy" "xander" "yara" "zack" "aaron" "bella" "carl" "dana")

WORDS=("shadow" "falcon" "tiger" "storm" "blaze" "frost" "venom" "phantom" "lunar" "solar"
       "crimson" "azure" "golden" "silver" "iron" "steel" "stone" "wind" "fire" "water"
       "earth" "void" "light" "dark" "neon" "cyber" "alpha" "beta" "gamma" "delta")

SUFFIXES=("123" "456" "789" "2020" "2021" "2022" "2023" "2024" "!" "!!" "@" "#" "007" "42" "99")

for i in $(seq 1 200); do
    if [ "$i" -eq "$TARGET_LINE" ]; then
        echo "pucci" >> "$USERS_FILE"
        echo "heaven" >> "$PASSWORDS_FILE"
    else
        # Génère un username aléatoire
        NAME=${FIRST_NAMES[$((RANDOM % ${#FIRST_NAMES[@]}))]}
        WORD=${WORDS[$((RANDOM % ${#WORDS[@]}))]}
        NUM=$((RANDOM % 9999))
        USERNAME="${NAME}_${WORD}${NUM}"
        echo "$USERNAME" >> "$USERS_FILE"

        # Génère un mot de passe aléatoire
        W1=${WORDS[$((RANDOM % ${#WORDS[@]}))]}
        W2=${WORDS[$((RANDOM % ${#WORDS[@]}))]}
        SUFFIX=${SUFFIXES[$((RANDOM % ${#SUFFIXES[@]}))]}
        PASSWORD="${W1}${W2}${SUFFIX}"
        echo "$PASSWORD" >> "$PASSWORDS_FILE"
    fi
done

echo "[+] users.txt et passwords.txt générés avec succès (ligne ${TARGET_LINE} = pucci:heaven)"
