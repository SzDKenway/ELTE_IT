#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <fcntl.h>
#include <sys/types.h>
#include <sys/stat.h>
#include <unistd.h>
#include <errno.h>

int main()
{
    
    int choice; // menu choice
    char name[31];
    int age;
    char phone[12];
    char prof[][12] = {"kőműves", "ács", "burkoló", "programozó"};
    int choice2; //szakma choice

    //--------------------------------FŐMENÜ--------------------------------
    printf("Add meg, hogy:\n'1' - FELVENNI szeretnél\n'2' - Meglévőt MÓDOSÍTANI\n'3' - Meglévőt TÖRÖLNI\n'4' - listázni a NEVEKET\n'5' - listázni SZAKMA szerint\nVálasztásod: ");
    if (scanf("%d", &choice) != 1)
    {
        printf("Hiba: érvénytelen bemenet!\n");
        return 1;
    }

    if (choice < 1 || choice > 5)
    {
        printf("Hiba: a válaszod csak 1-5 között lehet.\n");
        return 1;
    }

    if (choice == 1)
    {
        //--------------------------------NÉV--------------------------------
        printf("Add meg a neved (4–30 karakter, SPACE nélkül): ");
        scanf("%s", name);

        if (strlen(name) < 4 || strlen(name) > 30)
        {
            printf("Hiba: a névnek 4 és 30 karakter között kell lennie!\n");
            return 1;
        }
        int fin_check = open("jelentkezok.txt", O_RDONLY);
        if (fin_check >= 0)  // ha létezik a fájl
        {
            char buffer[10000];
            int bytes = read(fin_check, buffer, sizeof(buffer) - 1);
            if (bytes >= 0)
            {
                buffer[bytes] = '\0';
                char *p = buffer;
                char *lines[1000];
                int lineCount = 0;
                lines[lineCount++] = p;
                while ((p = strchr(p, '\n')) != NULL)
                {
                    *p = '\0';
                    p++;
                    if (*p != '\0') lines[lineCount++] = p;
                }

                for (int i = 0; i < lineCount; i += 4)  // minden név az i-edik
                {
                    if (strcmp(lines[i], name) == 0)
                    {
                        printf("Hiba: ez a név már szerepel a rendszerben!\n");
                        close(fin_check);
                        return 1;
                    }
                }
            }
            close(fin_check);
        }

        //--------------------------------ÉLETKOR--------------------------------
        printf("Add meg az életkorod (18–65 között): ");
        if (scanf("%d", &age) != 1)
        {
            printf("Hiba: az életkornak számnak kell lennie!\n");
            return 1;
        }

        if (age < 18 || age > 65)
        {
            printf("Hiba: az életkornak 18 és 65 között kell lennie!\n");
            return 1;
        }

        //--------------------------------TELEFONSZÁM--------------------------------
        printf("Add meg a telefonszámod (pontosan 11 számjegy): ");
        scanf("%s", phone);

        int i = 0;
        while (phone[i] != '\0')
        {
            if (phone[i] < '0' || phone[i] > '9')
            {
                printf("Hiba: a telefonszám csak számjegyeket tartalmazhat!\n");
                return 1;
            }
            i++;
        }

        if (i != 11)
        {
            printf("Hiba: a telefonszámnak pontosan 11 számjegynek kell lennie!\n");
            return 1;
        }

        //--------------------------------SZAKMA--------------------------------
        printf("Válassz szakmát:\n'1' - kőműves\n'2' - ács\n'3' - burkoló\n'4' - programozó\nVálasztásod: ");
        scanf("%d", &choice2);

        if (choice2 < 1 || choice2 > 4)
        {
            printf("Hiba: a válaszod csak 1-4 között lehet.\n");
            return 1;
        }

        //--------------------------------FÁJLBA ÍRÁS CHAR-ONKÉNT--------------------------------
        int f = open("jelentkezok.txt", O_WRONLY | O_CREAT | O_APPEND, S_IRUSR | S_IWUSR); //O_TRUNC helyett O_APPEND
        if (f < 0)
        {
            perror("Hiba a fájl megnyitásakor");
            exit(1);
        }

        for (i = 0; i < strlen(name); i++)
        {
            if (write(f, &name[i], sizeof(char)) != sizeof(char))
            {
                perror("Hiba írás közben");
                exit(1);
            }
        }
        if (write(f, "\n", 1) != 1)
        {
            perror("Hiba írás közben");
            exit(1);
        }

        char ageStr[4];
        sprintf(ageStr, "%d", age);
        for (i = 0; i < strlen(ageStr); i++)
        {
            if (write(f, &ageStr[i], sizeof(char)) != sizeof(char))
            {
                perror("Hiba írás közben");
                exit(1);
            }
        }
        if (write(f, "\n", 1) != 1)
        {
            perror("Hiba írás közben");
            exit(1);
        }

        for (i = 0; i < strlen(phone); i++)
        {
            if (write(f, &phone[i], sizeof(char)) != sizeof(char))
            {
                perror("Hiba írás közben");
                exit(1);
            }
        }
        if (write(f, "\n", 1) != 1)
        {
            perror("Hiba írás közben");
            exit(1);
        }

        for (i = 0; i < strlen(prof[choice2 - 1]); i++)
        {
            if (write(f, &prof[choice2 - 1][i], sizeof(char)) != sizeof(char))
            {
                perror("Hiba írás közben");
                exit(1);
            }
        }
        if (write(f, "\n", 1) != 1)
        {
            perror("Hiba írás közben");
            exit(1);
        }

        close(f);

        printf("Adatok sikeresen elmentve a jelentkezok.txt fájlba!\n");
    }
    //<<<<<<<<<<<<<<<<<<<<<<<<<<< Funkció 2 >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
    else if (choice == 2)
    {
        char keresett[31];
        printf("Add meg a módosítandó nevet: ");
        scanf("%s", keresett);

        int fin = open("jelentkezok.txt", O_RDONLY);
        if (fin < 0)
        {
            perror("Hiba a fájl megnyitásakor");
            exit(1);
        }

        char buffer[10000];
        int bytes = read(fin, buffer, sizeof(buffer) - 1);
        if (bytes < 0)
        {
            perror("Hiba a fájl olvasásakor");
            close(fin);
            exit(1);
        }
        close(fin);
        if (bytes == 0)
        {
            printf("A fájl üres.\n");
            return 1;
        }

        buffer[bytes] = '\0';

        char *p = buffer;               // p mutató a buffer elejére mutat (buffer = nagy karaktertömb, pl. egy fájl tartalma)
        char *lines[1000];              // pointerek tömbje, minden elem egy sor elejére fog mutatni
        int lineCount = 0;              // számláló: eddig hány sort találtunk

        lines[lineCount++] = p;         // az első sor kezdete a buffer eleje -> elmentjük az első sort

        // addig ismétel, amíg talál '\n' karaktert a bufferben
        while ((p = strchr(p, '\n')) != NULL)
        {
            *p = '\0';                  // az aktuális '\n'-t lezárjuk '\0'-val -> ezzel véget ér az adott sor
            p++;                        // lépünk a következő karakterre (a következő sor elejére)

            if (*p != '\0')             // ha nem a buffer vége (még van szöveg)
            {
                lines[lineCount++] = p; // elmentjük a következő sor kezdőcímét
            }
        }


        int talalat = 0;

        for (int i = 0; i < lineCount - 3; i += 4)
        {
            if (strcmp(lines[i], keresett) == 0)
            {
                talalat = 1;

                printf("Új név: ");
                char ujnev[31];
                scanf("%s", ujnev);

                if (strlen(ujnev) > strlen(lines[i]))
                {
                    printf("Hiba: az új név nem lehet hosszabb, mint az eredeti!\n");
                    return 1;
                }

                strcpy(lines[i], ujnev);

                printf("Új életkor: ");
                int newAge;
                scanf("%d", &newAge);
                char tmp[10];
                sprintf(tmp, "%d", newAge);
                strcpy(lines[i + 1], tmp);

                printf("Új telefonszám: ");
                scanf("%s", lines[i + 2]);

                printf("Válassz új szakmát:\n'1' - kőműves\n'2' - ács\n'3' - burkoló\n'4' - programozó\nVálasztásod: ");
                scanf("%d", &choice2);

                if (choice2 < 1 || choice2 > 4)
                {
                    printf("Hiba: a válaszod csak 1-4 között lehet.\n");
                    return 1;
                }

                strcpy(lines[i + 3], prof[choice2 - 1]);
                break;
            }
        }

        if (!talalat)
        {
            printf("Nincs ilyen nevű jelentkező.\n");
            return 0;
        }

        int f = open("jelentkezok.txt", O_WRONLY | O_CREAT | O_TRUNC, S_IRUSR | S_IWUSR);
        if (f < 0)
        {
            perror("Hiba a fájl újraírásakor");
            exit(1);
        }

        for (int i = 0; i < lineCount; i += 4)
        {
            for (int j = 0; j < 4; j++)
            {
                write(f, lines[i + j], strlen(lines[i + j]));
                write(f, "\n", 1);
            }
        }
        close(f);
        printf("Sikeresen módosítva!\n");
    }

    //<<<<<<<<<<<<<<<<<<<<<<<<<<< Funkció 3 >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
    else if (choice == 3)
    {
        char keresett[31];
        printf("Add meg a törlendő nevet: ");
        scanf("%s", keresett);

        int fin = open("jelentkezok.txt", O_RDONLY);
        if (fin < 0)
        {
            perror("Hiba a fájl megnyitásakor");
            exit(1);
        }

        char buffer[10000];
        int bytes = read(fin, buffer, sizeof(buffer) - 1);
        if (bytes < 0)
        {
            perror("Hiba a fájl olvasásakor");
            close(fin);
            exit(1);
        }
        close(fin);
        if (bytes == 0)
        {
            printf("A fájl üres.\n");
            return 1;
        }
        buffer[bytes] = '\0';

        char *p = buffer;
        char *lines[1000];
        int lineCount = 0;
        lines[lineCount++] = p;
        while ((p = strchr(p, '\n')) != NULL)
        {
            *p = '\0';
            p++;
            if (*p != '\0')
            {
                lines[lineCount++] = p;
            }
        }

        int fout = open("jelentkezok.txt", O_WRONLY | O_CREAT | O_TRUNC, S_IRUSR | S_IWUSR);
        if (fout < 0)
        {
            perror("Hiba a fájl újraírásakor");
            exit(1);
        }

        int talalat = 0;

        for (int i = 0; i + 3 < lineCount; i += 4)
        {
            if (strcmp(lines[i], keresett) == 0)
            {
                talalat = 1;
                continue;
            }

            for (int k = 0; k < 4; k++)
            {
                if (write(fout, lines[i + k], strlen(lines[i + k])) != (ssize_t)strlen(lines[i + k]))
                {
                    perror("Hiba írás közben");
                    close(fout);
                    exit(1);
                }
                if (write(fout, "\n", 1) != 1)
                {
                    perror("Hiba írás közben");
                    close(fout);
                    exit(1);
                }
            }
        }

        close(fout);

        if (talalat)
        {
            printf("Jelentkező törölve!\n");
        }
        else
        {
            printf("Nincs ilyen nevű jelentkező.\n");
        }
    }

    //<<<<<<<<<<<<<<<<<<<<<<<<<<< Funkció 4 >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
    else if (choice == 4)
    {
        int fin = open("jelentkezok.txt", O_RDONLY);
        if (fin < 0)
        {
            printf("Nincs még adat a fájlban!\n");
            return 1;
        }

        char buffer[10000];
        int bytes = read(fin, buffer, sizeof(buffer) - 1);
        if (bytes < 0)
        {
            perror("Hiba a fájl olvasásakor");
            close(fin);
            exit(1);
        }
        close(fin);
        buffer[bytes] = '\0';

        char *p = buffer;
        char *lines[1000];
        int lineCount = 0;
        lines[lineCount++] = p;
        while ((p = strchr(p, '\n')) != NULL)
        {
            *p = '\0';
            p++;
            lines[lineCount++] = p;
        }

        printf("Nevek listája:\n");
        for (int i = 0; i < lineCount; i += 4) 
        {
            if (lines[i] != NULL && lines[i][0] != '\0')  // csak ha nem üres
            {
                printf("- %s\n", lines[i]);
            }
        }
    }

    //<<<<<<<<<<<<<<<<<<<<<<<<<<< Funkció 5 >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
    else if (choice == 5)
    {
        printf("Válassz szakmát:\n'1' - kőműves\n'2' - ács\n'3' - burkoló\n'4' - programozó\nVálasztásod: ");
        if (scanf("%d", &choice2) != 1)
        {
            printf("Hiba: érvénytelen választás!\n");
            return 1;
        }

        if (choice2 < 1 || choice2 > 4)
        {
            printf("Hiba: a válaszod csak 1-4 között lehet.\n");
            return 1;
        }

        int fin = open("jelentkezok.txt", O_RDONLY);
        if (fin < 0)
        {
            printf("Nincs adat a fájlban!\n");
            return 1;
        }

        char buffer[10000];
        int bytes = read(fin, buffer, sizeof(buffer) - 1);
        if (bytes < 0)
        {
            perror("Hiba a fájl olvasásakor");
            close(fin);
            exit(1);
        }
        close(fin);
        buffer[bytes] = '\0';

        char *p = buffer;
        char *lines[1000];
        int lineCount = 0;
        lines[lineCount++] = p;
        while ((p = strchr(p, '\n')) != NULL)
        {
            *p = '\0';
            p++;
            lines[lineCount++] = p;
        }

        int talalat = 0;
        printf("(%s)\nszakmájú jelentkezők:\n", prof[choice2 - 1]);
        for (int i = 0; i + 3 < lineCount; i += 4)
        {
            if (strcmp(lines[i + 3], prof[choice2 - 1]) == 0)
            {
                printf("- %s\n", lines[i]);
                talalat = 1;
            }
        }
        if (!talalat)
        {
            printf("Nincs ilyen szakmájú jelentkező.\n");
        }
    }

    return 0;
}
