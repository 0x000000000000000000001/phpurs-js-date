module ParseTest where
import Prelude
import Data.Argonaut.Core (Json)
import Data.Argonaut.Parser (jsonParser)
import Data.Argonaut.Decode (decodeJson)
import Data.Argonaut.Decode.Decoders (decodeJObject, decodeString)
import Data.Argonaut.Decode.Combinators (getField)
import Data.Either (Either(..))
import Effect.Console (logShow)
import Control.Alt ((<|>))

test :: String -> Either String String
test str = do
  json <- jsonParser str
  obj <- decodeJObject json
  getField decodeString obj "name" <|> \_ -> getField decodeString obj "constructorName"
