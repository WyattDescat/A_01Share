<?php
    class photo {
        private ?int $id;
        private ?string $chemin;

        public function __construct(?int $id=null, ?string $chemin=null){
            $this->id = $id;
            $this->chemin = $chemin;
        }

        /**
         * Get the value of chemin
         */
        public function getChemin(): ?string
        {
                return $this->chemin;
        }

        /**
         * Set the value of chemin
         */
        public function setChemin(?string $chemin): void
        {
                $this->chemin = $chemin;
        }

        /**
         * Get the value of id
         */
        public function getId(): ?int
        {
                return $this->id;
        }

        /**
         * Set the value of id
         */
        public function setId(?int $id): void
        {
                $this->id = $id;
        }
        

    }